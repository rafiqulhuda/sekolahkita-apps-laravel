<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Location;
use App\Models\Recommendation;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'gender',
        'birth_date',
        'current_level',
        'average_score',
        'interest',
        'preferred_level',
        'preferred_location_id',
        'budget_min',
        'budget_max',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function preferredLocation()
    {
        return $this->belongsTo(Location::class , 'preferred_location_id');
    }

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }
}