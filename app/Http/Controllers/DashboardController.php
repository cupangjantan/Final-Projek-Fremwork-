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

        return view('dashboard', compact('days', 'dueTasks', 'reminders', 'conflictCount'));
    }
}
