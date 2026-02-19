<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $primaryKey = 'event_id';

    protected $fillable = [
        'event_title','event_description','event_type','event_category',
        'event_status','start_date','end_date','voting_start_time',
        'voting_end_time','is_active','result_published',
        'created_by','approved_by','organization_id',
    ];

    public function positions()
    {
        return $this->hasMany(Position::class, 'event_id');
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'event_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'event_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }
}
