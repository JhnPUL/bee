<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $primaryKey = 'audit_id';

    protected $fillable = [
        'audit_action','audit_user_id','event_id','candidate_id',
        'audit_timestamp','audit_description','verification_status',
        'verified_by','verification_hash','ip_address','device_info',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'audit_user_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
}
