<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate;
use App\Models\Event;
use App\Models\Position;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CandidateController extends Controller
{
    public function index()
    {
        $candidates = Candidate::with(['event', 'position', 'user'])
            ->orderByDesc('event_id')
            ->paginate(15);

        return view('candidates.index', compact('candidates'));
    }

    public function create()
    {
        $events    = Event::orderByDesc('event_id')->get();
        $positions = Position::orderBy('display_order')->get();
        $users     = User::with('studentProfile')->orderBy('email')->get();

        return view('candidates.create', compact('events', 'positions', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'              => 'required|exists:users,id',
            'event_id'             => 'required|exists:events,event_id',
            'position_id'          => 'required|exists:positions,position_id',
            'candidate_name'       => 'required|string|max:255',
            'candidate_partylist'  => 'nullable|string|max:255',
            'candidate_biography'  => 'nullable|string',
            'candidate_platform'   => 'nullable|string',
            'candidate_photo'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('candidate_photo')) {
            $data['candidate_photo'] = $request->file('candidate_photo')
                ->store('candidates', 'public');
        }

        $data['candidate_status'] = 'pending';
        $data['created_by']       = Auth::id();

        Candidate::create($data);

        return redirect()->route('candidates.index')
            ->with('success', 'Candidate created successfully.');
    }

    public function show(Candidate $candidate)
    {
        $candidate->load(['event', 'position', 'user.studentProfile']);

        return view('candidates.show', compact('candidate'));
    }

    public function edit(Candidate $candidate)
    {
        $events    = Event::orderByDesc('event_id')->get();
        $positions = Position::where('event_id', $candidate->event_id)
            ->orderBy('display_order')->get();
        $users     = User::with('studentProfile')->orderBy('email')->get();

        return view('candidates.edit', compact('candidate', 'events', 'positions', 'users'));
    }

    public function update(Request $request, Candidate $candidate)
    {
        $data = $request->validate([
            'user_id'              => 'required|exists:users,id',
            'event_id'             => 'required|exists:events,event_id',
            'position_id'          => 'required|exists:positions,position_id',
            'candidate_name'       => 'required|string|max:255',
            'candidate_partylist'  => 'nullable|string|max:255',
            'candidate_biography'  => 'nullable|string',
            'candidate_platform'   => 'nullable|string',
            'candidate_status'     => 'required|string',
            'candidate_photo'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('candidate_photo')) {
            $data['candidate_photo'] = $request->file('candidate_photo')
                ->store('candidates', 'public');
        }

        $candidate->update($data);

        return redirect()->route('candidates.index')
            ->with('success', 'Candidate updated successfully.');
    }

    public function destroy(Candidate $candidate)
    {
        $candidate->delete();

        return redirect()->route('candidates.index')
            ->with('success', 'Candidate deleted.');
    }
}
