<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Location;
use App\Models\RecommendationResult;

class Recommendation extends Model
{
    protected $fillable = [
        'student_id',
        'preferred_level',
        'preferred_location_id',
        'min_budget',
        'max_budget',
        'interest',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function preferredLocation()
    {
        return $this->belongsTo(Location::class , 'preferred_location_id');
    }

    public function results()
    {
        return $this->hasMany(RecommendationResult::class);
    }
}