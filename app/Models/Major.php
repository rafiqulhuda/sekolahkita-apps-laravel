<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    protected $fillable = ['name', 'level_applicable'];

    public function schools()
    {
        return $this->belongsToMany(School::class , 'school_majors');
    }
}