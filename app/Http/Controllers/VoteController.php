<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Position;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\ElectionVoterStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VoteController extends Controller
{
    public function showBallot(Event $event)
    {
        $user = Auth::user();

        // Check eligibility & status
        $status = ElectionVoterStatus::where('user_id', $user->id)
            ->where('election_id', $event->event_id)
            ->first();

        if (! $status || $status->status !== 'eligible') {
            abort(403, 'You are not eligible to vote in this election.');
        }

        if (now()->lt($event->voting_start_time) || now()->gt($event->voting_end_time)) {
            abort(403, 'Voting is not open for this election.');
        }

        $positions = Position::with(['candidates' => function ($q) {
            $q->where('candidate_status', 'approved');
        }])->where('event_id', $event->event_id)
          ->where('is_active', true)
          ->orderBy('display_order')
          ->get();

        return view('votes.ballot', compact('event', 'positions'));
    }

    public function store(Request $request, Event $event)
    {
        $user = Auth::user();

        // Wrap in transaction to safely enforce unique constraint
        DB::transaction(function () use ($request, $event, $user) {
            $positions = Position::where('event_id', $event->event_id)
                ->where('is_active', true)
                ->get();

            foreach ($positions as $position) {
                $field = 'position_'.$position->position_id; // e.g. position_3

                if (! $request->has($field)) {
                    continue; // abstain for this position
                }

                $candidateId = $request->input($field);

                if ($candidateId) {
                    $candidate = Candidate::where('candidate_id', $candidateId)
                        ->where('event_id', $event->event_id)
                        ->where('position_id', $position->position_id)
                        ->where('candidate_status', 'approved')
                        ->firstOrFail();
                }

                Vote::create([
                    'user_id'        => $user->id,
                    'event_id'       => $event->event_id,
                    'position_id'    => $position->position_id,
                    'candidate_id'   => $candidateId ?: null,
                    'vote_timestamp' => Carbon::now(),
                    'vote_status'    => 'pending', // will update after blockchain
                ]);
            }

            // Mark as voted in election_voter_status
            ElectionVoterStatus::where('user_id', $user->id)
                ->where('election_id', $event->event_id)
                ->update([
                    'status'   => 'voted',
                    'voted_at' => Carbon::now(),
                ]);
        });

        return redirect()->route('dashboard')
            ->with('success', 'Your vote has been recorded.');
    }
}
