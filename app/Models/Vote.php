<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $primaryKey = 'vote_id';

    protected $fillable = [
        'user_id','event_id','position_id','candidate_id',
        'vote_timestamp','vote_status',
        'blockchain_txn_hash','block_number','gas_fee',
        'transaction_status','encrypted_vote_data','vote_signature',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
}
