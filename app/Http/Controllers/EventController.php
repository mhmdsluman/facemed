<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class EventController extends Controller
{
    public function index()
    {
        return Inertia::render('Events/Index', [
            'events' => Event::where('start_time', '>=', now())->orderBy('start_time')->paginate(12),
        ]);
    }

    public function create()
    {
        return Inertia::render('Events/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('events', 'public');
        }

        $event = Auth::user()->events()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'location' => $validated['location'],
            'image_url' => $imagePath,
        ]);

        return redirect()->route('events.show', $event)->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        $isAttending = Auth::user()->rsvps()->where('event_id', $event->id)->exists();

        return Inertia::render('Events/Show', [
            'event' => $event->load('creator:id,name'),
            'isAttending' => $isAttending,
        ]);
    }

    /**
     * Add the current user to the event's attendees.
     */
    public function rsvp(Event $event)
    {
        $event->attendees()->syncWithoutDetaching(Auth::id());

        return back()->with('success', 'You are now attending this event.');
    }

    /**
     * Remove the current user from the event's attendees.
     */
    public function cancelRsvp(Event $event)
    {
        $event->attendees()->detach(Auth::id());

        return back()->with('success', 'You have canceled your RSVP.');
    }
}
