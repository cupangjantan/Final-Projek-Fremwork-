<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Services\ConflictDetector;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class EventController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $user = $request->user();

        $events = $user->events()
            ->with('organization') // eager loading: hindari N+1
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($request->organization_id, fn ($q, $id) => $q->where('organization_id', $id))
            ->when($request->from, fn ($q, $d) => $q->whereDate('event_date', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('event_date', '<=', $d))
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        $organizations = $user->organizations()->orderBy('name')->get();

        return view('events.index', compact('events', 'organizations'));
    }

    public function create(Request $request)
    {
        $organizations = $request->user()->organizations()->orderBy('name')->get();

        if ($organizations->isEmpty()) {
            return redirect()->route('organizations.create')
                ->with('success', 'Tambahkan organisasi terlebih dahulu sebelum membuat agenda.');
        }

        return view('events.create', compact('organizations'));
    }

    public function store(EventRequest $request, ConflictDetector $detector)
    {
        $data = $request->validated();

        if (! $request->boolean('confirm_conflict')) {
            $conflicts = $detector->conflictsForEvent($request->user(), $data['event_date'], $data['start_time'], $data['end_time']);
            if ($conflicts) {
                return back()->withInput()->with('conflicts', $conflicts);
            }
        }

        $request->user()->events()->create($data);

        return redirect()->route('events.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Request $request, Event $event)
    {
        $this->authorize('update', $event);

        $organizations = $request->user()->organizations()->orderBy('name')->get();

        return view('events.edit', compact('event', 'organizations'));
    }

    public function update(EventRequest $request, Event $event, ConflictDetector $detector)
    {
        $this->authorize('update', $event);

        $data = $request->validated();

        if (! $request->boolean('confirm_conflict')) {
            $conflicts = $detector->conflictsForEvent($request->user(), $data['event_date'], $data['start_time'], $data['end_time'], $event->id);
            if ($conflicts) {
                return back()->withInput()->with('conflicts', $conflicts);
            }
        }

        $event->update($data);

        return redirect()->route('events.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }
}
