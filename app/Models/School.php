<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = [
        'name',
        'level_id',
        'accreditation_id',
        'location_id',
        'address',
        'description',
        'tuition_fee_min',
        'tuition_fee_max',
        'rating',
        'latitude',
        'longitude',
        'website',
        'is_active',
    ];

    public function level()
    {
        return $this->belongsTo(SchoolLevel::class , 'level_id');
    }

    public function accreditation()
    {
        return $this->belongsTo(Accreditation::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function majors()
    {
        return $this->belongsToMany(Major::class , 'school_majors');
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class , 'school_facilities');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
}