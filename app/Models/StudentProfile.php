<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class StudentProfile extends Model
{
    protected $fillable = [
        'user_id','student_number','first_name','middle_name','last_name',
        'course','year_level','section','campus','contact_number','profile_picture_path',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studentOrganizations(): HasMany
    {
        return $this->hasMany(StudentOrganization::class);
    }
}
