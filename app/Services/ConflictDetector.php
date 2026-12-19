<?php

namespace App\Services;

use App\Models\ClassSchedule;
use App\Models\Event;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Membuat daftar kegiatan per hari (kuliah + agenda organisasi)
 * dan menandai kegiatan yang jamnya saling tumpang tindih.
 */
class ConflictDetector
{
    /**
     * @return Collection<string, Collection<int, array>>  key = tanggal Y-m-d
     */
    public function forRange(User $user, CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        $schedules = $user->classSchedules()->with('course')->get();
        $events = $user->events()->with('organization')
            ->whereBetween('event_date', [$from->toDateString(), $to->toDateString()])
            ->get();

        $days = collect();

        for ($day = $from->startOfDay(); $day->lte($to); $day = $day->addDay()) {
            $items = collect();

            foreach ($schedules->where('day_of_week', $day->dayOfWeekIso) as $s) {
                $items->push($this->fromSchedule($s));
            }

            foreach ($events->filter(fn (Event $e) => $e->event_date->isSameDay($day)) as $e) {
                $items->push($this->fromEvent($e));
            }

            $days->put($day->toDateString(), $this->markConflicts($items)->sortBy('start')->values());
        }

        return $days;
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

    private function fromSchedule(ClassSchedule $s): array
    {
        return [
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
            'type'  => 'agenda',
            'title' => $e->title,
            'start' => substr($e->start_time, 0, 5),
            'end'   => substr($e->end_time, 0, 5),
            'place' => $e->location,
        ];
    }
}
