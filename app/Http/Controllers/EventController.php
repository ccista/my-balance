<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Action;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // История событий
    public function index()
    {
        $events = Event::with(['action.category'])
            ->latest('occurred_at')
            ->paginate(20);

        return view('events.index', compact('events'));
    }

    // Форма добавления события
    public function create()
    {
        $actions = Action::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('events.create', compact('actions'));
    }

    // Сохранение события
    public function store(Request $request)
    {
        $validated = $request->validate([
            'action_id' => 'required|exists:actions,id',
            'occurred_at' => 'required|date',
            'rating' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string|max:5000',
        ]);

        // Не позволяем выбирать архивные действия
        $action = Action::where('is_active', true)
            ->findOrFail($validated['action_id']);

        $action->events()->create([
            'occurred_at' => $validated['occurred_at'],
            'rating' => $validated['rating'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('events.index')
            ->with('success', 'Событие успешно сохранено!');
    }

    public function edit(Event $event)
    {
        $actions = Action::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('events.edit', compact('event', 'actions'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'action_id' => 'required|exists:actions,id',
            'occurred_at' => 'required|date',
            'rating' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string|max:5000',
        ]);

        $action = Action::findOrFail($validated['action_id']);

        $event->update([
            'action_id' => $action->id,
            'occurred_at' => $validated['occurred_at'],
            'rating' => $validated['rating'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('events.index')
            ->with('success', 'Событие успешно обновлено.');        
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('success', 'Событие успешно удалено.');
    }

}
