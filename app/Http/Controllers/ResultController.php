<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;


class ResultController extends Controller
{
    public function show(Event $event)
{
    $positions = $event->positions()
        ->with(['candidates' => function ($q) use ($event) {
            $q->withCount(['votes as vote_count' => function ($q2) use ($event) {
                $q2->where('event_id', $event->event_id);
            }]);
        }])
        ->orderBy('display_order')
        ->get();

    return view('results.show', compact('event', 'positions'));
}
}
