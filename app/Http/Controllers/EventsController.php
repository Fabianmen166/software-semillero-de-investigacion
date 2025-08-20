<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EventsController extends Controller
{
    public function calendar(): View
    {
        return view('events.calendar');
    }

    public function feed(Request $request)
    {
        // Optionally, filter by date range if FullCalendar provides start/end
        $query = Event::query()->with('creator')->orderBy('event_date');

        if ($request->filled('start')) {
            $query->whereDate('event_date', '>=', $request->get('start'));
        }
        if ($request->filled('end')) {
            $query->whereDate('event_date', '<=', $request->get('end'));
        }

        $events = $query->get()->map(function (Event $e) {
            return [
                'id' => $e->id,
                'title' => $e->title,
                'start' => $e->event_date->toIso8601String(),
                'extendedProps' => [
                    'description' => $e->description,
                    'creator' => $e->creator?->name,
                ],
            ];
        });

        return response()->json($events);
    }

    public function create(): View
    {
        return view('events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'event_date' => ['required','date'],
        ]);
        $data['created_by'] = Auth::id();

        Event::create($data);

        return redirect()->route('events.calendar')->with('status', 'Evento creado.');
    }

    public function edit(Event $event): View
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'event_date' => ['required','date'],
        ]);

        $event->update($data);

        return redirect()->route('events.calendar')->with('status', 'Evento actualizado.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();
        return redirect()->route('events.calendar')->with('status', 'Evento eliminado.');
    }
}
