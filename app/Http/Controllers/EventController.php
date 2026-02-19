<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Organization;
use Illuminate\Support\Facades\Auth;


class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('organization')
            ->orderByDesc('event_id')
            ->paginate(10);

        return view('events.index', compact('events'));
    }

    public function create()
    {
        $organizations = Organization::orderBy('name')->get();

        return view('events.create', compact('organizations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_title'        => 'required|string|max:255',
            'event_description'  => 'nullable|string',
            'event_type'         => 'required|string|max:100',
            'event_category'     => 'required|string|max:100',
            'start_date'         => 'required|date',
            'end_date'           => 'required|date|after_or_equal:start_date',
            'voting_start_time'  => 'required|date',
            'voting_end_time'    => 'required|date|after_or_equal:voting_start_time',
            'organization_id'    => 'required|exists:organizations,id',
        ]);

        $data['event_status']     = 'draft';
        $data['is_active']        = true;
        $data['result_published'] = false;
        $data['created_by']       = Auth::id();
        $data['approved_by']      = null;

        Event::create($data);

        return redirect()->route('events.index')
            ->with('success', 'Election event created successfully.');
    }

    public function show(Event $event)
    {
        $event->load('positions', 'candidates');

        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $organizations = Organization::orderBy('name')->get();

        return view('events.edit', compact('event', 'organizations'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'event_title'        => 'required|string|max:255',
            'event_description'  => 'nullable|string',
            'event_type'         => 'required|string|max:100',
            'event_category'     => 'required|string|max:100',
            'start_date'         => 'required|date',
            'end_date'           => 'required|date|after_or_equal:start_date',
            'voting_start_time'  => 'required|date',
            'voting_end_time'    => 'required|date|after_or_equal:voting_start_time',
            'organization_id'    => 'required|exists:organizations,id',
            'event_status'       => 'required|string',
        ]);

        $event->update($data);

        return redirect()->route('events.index')
            ->with('success', 'Election event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Election event deleted.');
    }
}
