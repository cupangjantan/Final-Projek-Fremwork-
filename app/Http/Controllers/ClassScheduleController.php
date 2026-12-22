<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClassScheduleRequest;
use App\Http\Requests\UpdateClassScheduleRequest;
use App\Models\ClassSchedule;
use App\Services\ConflictDetector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ClassScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $schedules = $request->user()
            ->classSchedules()
            ->with('course')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('schedules.index', compact('schedules'));
    }

    public function create(Request $request): View
    {
        $courses = $request->user()->courses()->orderBy('name')->get();
        $days = ClassSchedule::DAYS;

        return view('schedules.create', compact('courses', 'days'));
    }

    public function store(StoreClassScheduleRequest $request, ConflictDetector $detector): RedirectResponse
    {
        $data = $request->validated();

        if (! $request->boolean('confirm_conflict')) {
            $conflicts = $detector->conflictsForSchedule($request->user(), (int) $data['day_of_week'], $data['start_time'], $data['end_time']);
            if ($conflicts) {
                return back()->withInput()->with('conflicts', $conflicts);
            }
        }

        $request->user()->classSchedules()->create($data);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal kuliah berhasil ditambahkan.');
    }

    public function edit(Request $request, ClassSchedule $schedule): View
    {
        Gate::authorize('update', $schedule);

        $courses = $request->user()->courses()->orderBy('name')->get();
        $days = ClassSchedule::DAYS;

        return view('schedules.edit', compact('schedule', 'courses', 'days'));
    }

    public function update(UpdateClassScheduleRequest $request, ClassSchedule $schedule, ConflictDetector $detector): RedirectResponse
    {
        Gate::authorize('update', $schedule);

        $data = $request->validated();

        if (! $request->boolean('confirm_conflict')) {
            $conflicts = $detector->conflictsForSchedule($request->user(), (int) $data['day_of_week'], $data['start_time'], $data['end_time'], $schedule->id);
            if ($conflicts) {
                return back()->withInput()->with('conflicts', $conflicts);
            }
        }

        $schedule->update($data);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal kuliah berhasil diperbarui.');
    }

    public function destroy(ClassSchedule $schedule): RedirectResponse
    {
        Gate::authorize('delete', $schedule);

        $schedule->delete();

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal kuliah berhasil dihapus.');
    }
}