<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = ['name'];

    public function schools()
    {
        return $this->belongsToMany(School::class , 'school_facilities');
    }
}