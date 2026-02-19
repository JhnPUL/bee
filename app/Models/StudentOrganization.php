<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentOrganization extends Model
{
     protected $fillable = [
        'student_profile_id','organization_id','role_in_org','joined_at','left_at',
    ];

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
