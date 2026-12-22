<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\ConflictDetector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Course;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = Task::where('user_id', Auth::id())
            ->filter($request->only(['search', 'priority', 'status', 'from', 'to']))
            ->orderBy('deadline_at')
            ->paginate(10)
            ->withQueryString();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
       $courses = Course::where('user_id', Auth::id())->orderBy('name')->get();

        return view('tasks.create', compact('courses'));
    }

    public function store(StoreTaskRequest $request, ConflictDetector $detector)
    {
        $data = $request->validated();

        if (! $request->boolean('confirm_conflict')) {
            $conflicts = $detector->conflictsForTask($request->user(), $data['deadline_at'], $data['est_minutes'] ?? null, $data['status']);
            if ($conflicts) {
                return back()->withInput()->with('conflicts', $conflicts);
            }
        }

        $data['user_id'] = Auth::id();
        $data['completed_at'] = $data['status'] === 'selesai' ? now() : null;

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        $courses = Course::where('user_id', Auth::id())->orderBy('name')->get();

        return view('tasks.edit', compact('task', 'courses'));
    }

    public function update(UpdateTaskRequest $request, Task $task, ConflictDetector $detector)
    {
        Gate::authorize('update', $task);

        $data = $request->validated();

        if (! $request->boolean('confirm_conflict')) {
            $conflicts = $detector->conflictsForTask($request->user(), $data['deadline_at'], $data['est_minutes'] ?? null, $data['status'], $task->id);
            if ($conflicts) {
                return back()->withInput()->with('conflicts', $conflicts);
            }
        }

        $data['completed_at'] = $data['status'] === 'selesai' ? ($task->completed_at ?? now()) : null;

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }
}