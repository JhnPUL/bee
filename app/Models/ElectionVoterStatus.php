<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ElectionVoterStatus extends Model
{
    use HasFactory;

    protected $table = 'election_voter_status';

    protected $fillable = [
        'user_id',
        'election_id',
        'status',      // eligible, voted, ineligible, disqualified
        'voted_at',
        'tx_hash',
    ];

    protected $casts = [
        'voted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'election_id', 'event_id');
    }
}
