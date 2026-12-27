<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Services\ConflictDetector;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ConflictDetector $detector)
    {
        $user = $request->user();
        $today = CarbonImmutable::today();

        $days = $detector->forRange($user, $today, $today->addDays(6));

        $dueTasks = $user->tasks()
            ->where('status', '!=', 'selesai')
            ->where('deadline_at', '<=', now()->addDays(7))
            ->orderBy('deadline_at')
            ->limit(10)
            ->get();

        $reminders = Reminder::with('task')
            ->whereHas('task', fn ($q) => $q->where('user_id', $user->id))
            ->where('is_read', false)
            ->latest('remind_at')
            ->limit(10)
            ->get();

        $conflictCount = $days->flatten(1)->filter(fn ($i) => $i['conflicts_with'])->count();
        $todayCount = $days->get($today->toDateString(), collect())->count();

        $byStatus = $user->tasks()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $total = (int) $byStatus->sum();
        $done = (int) ($byStatus['selesai'] ?? 0);

        $taskStats = [
            'total'      => $total,
            'belum'      => (int) ($byStatus['belum'] ?? 0),
            'dikerjakan' => (int) ($byStatus['dikerjakan'] ?? 0),
            'selesai'    => $done,
            'overdue'    => $user->tasks()->where('status', '!=', 'selesai')->where('deadline_at', '<', now())->count(),
            'percent'    => $total > 0 ? (int) round($done / $total * 100) : 0,
        ];

        return view('dashboard', compact('days', 'dueTasks', 'reminders', 'conflictCount', 'todayCount', 'taskStats'));
    }

    public function markReminderRead(Request $request, Reminder $reminder)
    {
        abort_unless($reminder->task?->user_id === $request->user()->id, 403);
        $reminder->update(['is_read' => true]);

        return back();
    }
}
