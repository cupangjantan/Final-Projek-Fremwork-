<?php

namespace App\Http\Controllers;

use App\Models\ClassSchedule;
use App\Models\Task;
use App\Services\ConflictDetector;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PerkuliahanController extends Controller
{
    public function __invoke(Request $request, ConflictDetector $detector): View
    {
        $user = $request->user();

        $courses = $user->courses()->orderBy('code')->get();
        $totalCredits = (int) $courses->sum('credits');

        $rawDay = $request->query('day');
        $selectedDay = ($rawDay !== null && ctype_digit((string) $rawDay) && (int) $rawDay >= 1 && (int) $rawDay <= 7)
            ? (int) $rawDay
            : null;

        $allSchedules = $user->classSchedules()
            ->with('course')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        // Ambil info bentrok 7 hari ke depan dari ConflictDetector agar logika tetap satu sumber.
        $today = CarbonImmutable::today();
        $scheduleConflicts = [];
        foreach ($detector->forRange($user, $today, $today->addDays(6))->flatten(1) as $item) {
            if ($item['type'] === 'kuliah' && ! empty($item['conflicts_with'])) {
                $id = $item['id'];
                $scheduleConflicts[$id] = array_values(array_unique(array_merge(
                    $scheduleConflicts[$id] ?? [],
                    $item['conflicts_with']
                )));
            }
        }

        $groupedSchedules = $allSchedules
            ->when($selectedDay, fn ($c) => $c->where('day_of_week', $selectedDay))
            ->groupBy('day_of_week');

        $status = in_array($request->query('status'), ['belum', 'dikerjakan', 'selesai'], true)
            ? $request->query('status')
            : null;
        $search = trim((string) $request->query('q', ''));

        $tasks = $user->tasks()
            ->with('course')
            ->filter(['search' => $search ?: null, 'status' => $status])
            ->orderByRaw("CASE WHEN status = 'selesai' THEN 1 ELSE 0 END")
            ->orderBy('deadline_at')
            ->orderByRaw("CASE priority WHEN 'tinggi' THEN 1 WHEN 'sedang' THEN 2 ELSE 3 END")
            ->limit(5)
            ->get();

        $byStatus = $user->tasks()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $totalTasks = (int) $byStatus->sum();
        $doneTasks = (int) ($byStatus['selesai'] ?? 0);

        $taskStats = [
            'total'   => $totalTasks,
            'active'  => $totalTasks - $doneTasks,
            'done'    => $doneTasks,
            'overdue' => $user->tasks()->where('status', '!=', 'selesai')->where('deadline_at', '<', now())->count(),
            'percent' => $totalTasks > 0 ? (int) round($doneTasks / $totalTasks * 100) : 0,
        ];

        return view('perkuliahan', [
            'courses'           => $courses,
            'totalCredits'      => $totalCredits,
            'days'              => ClassSchedule::DAYS,
            'selectedDay'       => $selectedDay,
            'groupedSchedules'  => $groupedSchedules,
            'scheduleCount'     => $allSchedules->count(),
            'scheduleConflicts' => $scheduleConflicts,
            'conflictCount'     => count($scheduleConflicts),
            'tasks'             => $tasks,
            'taskStats'         => $taskStats,
            'selectedStatus'    => $status,
            'search'            => $search,
        ]);
    }

    public function toggleTask(Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        $completing = $task->status !== 'selesai';
        $task->update([
            'status'       => $completing ? 'selesai' : 'belum',
            'completed_at' => $completing ? now() : null,
        ]);

        return back();
    }
}
