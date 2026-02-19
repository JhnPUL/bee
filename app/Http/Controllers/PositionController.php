<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Position;
use App\Models\Event;

class PositionController extends Controller
{
    public function index()
    {
        $positions = Position::with('event')
            ->orderBy('event_id')
            ->orderBy('display_order')
            ->paginate(15);

        return view('positions.index', compact('positions'));
    }

    public function create()
    {
        $events = Event::orderByDesc('event_id')->get();

        return view('positions.create', compact('events'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_id'           => 'required|exists:events,event_id',
            'position_name'      => 'required|string|max:255',
            'position_description' => 'nullable|string',
            'max_vote_allowed'   => 'required|integer|min:1',
            'display_order'      => 'nullable|integer|min:0',
        ]);

        $data['is_active'] = true;

        Position::create($data);

        return redirect()->route('positions.index')
            ->with('success', 'Position created successfully.');
    }

    public function show(Position $position)
    {
        $position->load('event', 'candidates');

        return view('positions.show', compact('position'));
    }

    public function edit(Position $position)
    {
        $events = Event::orderByDesc('event_id')->get();

        return view('positions.edit', compact('position', 'events'));
    }

    public function update(Request $request, Position $position)
    {
        $data = $request->validate([
            'event_id'           => 'required|exists:events,event_id',
            'position_name'      => 'required|string|max:255',
            'position_description' => 'nullable|string',
            'max_vote_allowed'   => 'required|integer|min:1',
            'display_order'      => 'nullable|integer|min:0',
            'is_active'          => 'required|boolean',
        ]);

        $position->update($data);

        return redirect()->route('positions.index')
            ->with('success', 'Position updated successfully.');
    }

    public function destroy(Position $position)
    {
        $position->delete();

        return redirect()->route('positions.index')
            ->with('success', 'Position deleted.');
    }
}
