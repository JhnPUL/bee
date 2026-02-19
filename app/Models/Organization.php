<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = ['name','code','description','campus'];

    public function memberships()
    {
        return $this->hasMany(StudentOrganization::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'organization_id');
    }
}
