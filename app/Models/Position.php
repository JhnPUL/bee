<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $primaryKey = 'position_id';

    protected $fillable = [
        'event_id','position_name','position_description',
        'max_vote_allowed','display_order','is_active',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'position_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'position_id');
    }
}
