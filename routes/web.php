<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\ResultController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Event
Route::middleware(['auth'])->group(function () {
    Route::resource('events', EventController::class);
});

// Position
Route::middleware(['auth'])->group(function () {
    Route::resource('positions', PositionController::class);
});

//Candidate
Route::middleware(['auth'])->group(function () {
    Route::resource('candidates', CandidateController::class);
});

// Vote
Route::middleware(['auth'])->group(function () {
    Route::get('/events/{event}/ballot', [VoteController::class, 'showBallot'])
        ->name('votes.ballot');
    Route::post('/events/{event}/vote', [VoteController::class, 'store'])
        ->name('votes.store');
});

// Result
Route::middleware(['auth'])->get('/events/{event}/results', [ResultController::class, 'show'])
    ->name('results.show');


// Wiring routes
Route::middleware(['auth'])->group(function () {

    // Dashboard (Breeze default)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Elections
    Route::resource('events', EventController::class);

    // Positions
    Route::resource('positions', PositionController::class);

    // Candidates
    Route::resource('candidates', CandidateController::class);

    // Voting (ballot + submit)
    Route::get('/events/{event}/ballot', [VoteController::class, 'showBallot'])
        ->name('votes.ballot');
    Route::post('/events/{event}/vote', [VoteController::class, 'store'])
        ->name('votes.store');

    // Results per event
    Route::get('/events/{event}/results', [ResultController::class, 'show'])
        ->name('results.show');
});
require __DIR__.'/auth.php';
