<?php

namespace App\Services;

use App\Models\ClassSchedule;
use App\Models\Event;
use App\Models\Task;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Membuat daftar kegiatan per hari (kuliah + agenda organisasi + blok tugas)
 * dan menandai kegiatan yang jamnya saling tumpang tindih.
 */
class ConflictDetector
{
    private const MAX_TASK_MINUTES = 10080;
    /**
     * @return Collection<string, Collection<int, array>>  key = tanggal Y-m-d
     */
    public function forRange(User $user, CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        $schedules = $user->classSchedules()->with('course')->get();
        $events = $user->events()->with('organization')
            ->whereBetween('event_date', [$from->toDateString(), $to->toDateString()])
            ->get();
        $tasks = $this->incompleteTimedTasks($user, $from->startOfDay());

        $days = collect();

        for ($day = $from->startOfDay(); $day->lte($to); $day = $day->addDay()) {
            $items = collect();

            foreach ($schedules->where('day_of_week', $day->dayOfWeekIso) as $s) {
                $items->push($this->fromSchedule($s));
            }

            foreach ($events->filter(fn (Event $e) => $e->event_date->isSameDay($day)) as $e) {
                $items->push($this->fromEvent($e));
            }

            foreach ($tasks as $t) {
                if ($block = $this->taskBlockOnDay($t, $day)) {
                    $items->push($block);
                }
            }

            $days->put($day->toDateString(), $this->markConflicts($items)->sortBy('start')->values());
        }

        return $days;
    }

    /** Daftar bentrok untuk formulir Agenda pada tanggal tertentu. */
    public function conflictsForEvent(User $user, string $date, string $start, string $end, ?int $ignoreId = null): array
    {
        $day = CarbonImmutable::parse($date);

        return $this->overlappingLabels(
            $this->forRange($user, $day, $day)->get($day->toDateString(), collect()),
            $start,
            $end,
            'agenda',
            $ignoreId,
        );
    }

    /** Daftar bentrok untuk formulir Jadwal Kuliah mingguan (cek jadwal hari sama + agenda/tugas mendatang). */
    public function conflictsForSchedule(User $user, int $dayOfWeek, string $start, string $end, ?int $ignoreId = null): array
    {
        $today = CarbonImmutable::today();
        $conflicts = [];

        foreach ($user->classSchedules()->with('course')->where('day_of_week', $dayOfWeek)->get() as $s) {
            if ($s->id !== $ignoreId && self::overlaps($start, $end, $s->start_time, $s->end_time)) {
                $conflicts[] = $this->formatItem($this->fromSchedule($s));
            }
        }

        foreach ($user->events()->whereDate('event_date', '>=', $today->toDateString())->get() as $e) {
            if ($e->event_date->dayOfWeekIso === $dayOfWeek && self::overlaps($start, $end, $e->start_time, $e->end_time)) {
                $conflicts[] = $this->formatItem($this->fromEvent($e), $e->event_date->toImmutable());
            }
        }

        foreach ($this->incompleteTimedTasks($user, $today) as $t) {
            $blockStart = CarbonImmutable::instance($t->deadline_at)->subMinutes(min($t->est_minutes, self::MAX_TASK_MINUTES));
            $blockEnd = CarbonImmutable::instance($t->deadline_at);

            for ($day = $blockStart->startOfDay()->max($today); $day->lte($blockEnd); $day = $day->addDay()) {
                if ($day->dayOfWeekIso === $dayOfWeek && ($block = $this->taskBlockOnDay($t, $day))
                    && self::overlaps($start, $end, $block['start'], $block['end'])) {
                    $conflicts[] = $this->formatItem($block, $day);
                }
            }
        }

        return $conflicts;
    }

    /** Daftar bentrok untuk formulir Tugas berdasarkan blok [deadline - estimasi, deadline]. */
    public function conflictsForTask(User $user, string $deadlineAt, ?int $estMinutes, string $status, ?int $ignoreId = null): array
    {
        if ($status === 'selesai' || ! $estMinutes || $estMinutes < 1) {
            return [];
        }

        $end = CarbonImmutable::parse($deadlineAt);
        $start = $end->subMinutes(min($estMinutes, self::MAX_TASK_MINUTES));
        $days = $this->forRange($user, $start->startOfDay(), $end->startOfDay());
        $conflicts = [];

        for ($day = $start->startOfDay(); $day->lte($end); $day = $day->addDay()) {
            $range = $this->clipToDay($start, $end, $day);
            if (! $range) {
                continue;
            }

            foreach ($this->overlappingLabels($days->get($day->toDateString(), collect()), $range[0], $range[1], 'tugas', $ignoreId, $day) as $label) {
                $conflicts[] = $label;
            }
        }

        return $conflicts;
    }

    public function markConflicts(Collection $items): Collection
    {
        // Pakai array biasa: mengubah elemen Collection secara langsung tidak berefek.
        $list = $items->values()->map(fn ($i) => $i + ['conflicts_with' => []])->all();

        foreach ($list as $i => $a) {
            foreach ($list as $j => $b) {
                if ($i !== $j && self::overlaps($a['start'], $a['end'], $b['start'], $b['end'])) {
                    $list[$i]['conflicts_with'][] = $b['title'];
                }
            }
        }

        return collect($list);
    }

    /** Dua rentang bentrok bila saling tumpang tindih; bersebelahan (selesai 10:00, mulai 10:00) tidak dianggap bentrok. */
    public static function overlaps(string $startA, string $endA, string $startB, string $endB): bool
    {
        return substr($startA, 0, 5) < substr($endB, 0, 5)
            && substr($startB, 0, 5) < substr($endA, 0, 5);
    }

    private function incompleteTimedTasks(User $user, CarbonImmutable $from): Collection
    {
        return $user->tasks()->with('course')
            ->where('status', '!=', 'selesai')
            ->where('est_minutes', '>', 0)
            ->where('deadline_at', '>', $from)
            ->get();
    }

    private function taskBlockOnDay(Task $task, CarbonImmutable $day): ?array
    {
        $end = CarbonImmutable::instance($task->deadline_at);
        $start = $end->subMinutes(min($task->est_minutes, self::MAX_TASK_MINUTES));
        $range = $this->clipToDay($start, $end, $day);

        if (! $range) {
            return null;
        }

        return [
            'id'    => $task->id,
            'type'  => 'tugas',
            'title' => $task->title,
            'start' => $range[0],
            'end'   => $range[1],
            'place' => $task->course?->name,
        ];
    }

    /** Potong interval [start, end] ke batas satu hari; pakai 24:00 bila melewati tengah malam agar aman dibanding string HH:MM. */
    private function clipToDay(CarbonImmutable $start, CarbonImmutable $end, CarbonImmutable $day): ?array
    {
        $dayStart = $day->startOfDay();
        $dayEnd = $dayStart->addDay();

        if (! ($start->lt($dayEnd) && $end->gt($dayStart))) {
            return null;
        }

        $s = $start->max($dayStart);
        $e = $end->min($dayEnd);

        return [$s->format('H:i'), $e->equalTo($dayEnd) ? '24:00' : $e->format('H:i')];
    }

    private function overlappingLabels(Collection $items, string $start, string $end, string $ignoreType, ?int $ignoreId, ?CarbonImmutable $date = null): array
    {
        $out = [];

        foreach ($items as $item) {
            if ($item['type'] === $ignoreType && ($item['id'] ?? null) === $ignoreId) {
                continue;
            }
            if (self::overlaps($start, $end, $item['start'], $item['end'])) {
                $out[] = $this->formatItem($item, $date);
            }
        }

        return $out;
    }

    private function formatItem(array $item, ?CarbonImmutable $date = null): string
    {
        $dateText = $date ? ', '.$date->locale('id')->translatedFormat('d M Y') : '';

        return ucfirst($item['type']).": {$item['title']}{$dateText} ({$item['start']}–{$item['end']})";
    }

    private function fromSchedule(ClassSchedule $s): array
    {
        return [
            'id'    => $s->id,
            'type'  => 'kuliah',
            'title' => $s->course?->name ?? 'Kuliah',
            'start' => substr($s->start_time, 0, 5),
            'end'   => substr($s->end_time, 0, 5),
            'place' => $s->room,
        ];
    }

    private function fromEvent(Event $e): array
    {
        return [
            'id'    => $e->id,
            'type'  => 'agenda',
            'title' => $e->title,
            'start' => substr($e->start_time, 0, 5),
            'end'   => substr($e->end_time, 0, 5),
            'place' => $e->location,
        ];
    }
}
