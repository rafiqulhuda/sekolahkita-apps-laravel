<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accreditation extends Model
{
    protected $fillable = ['grade', 'description'];

    public function schools()
    {
        return $this->hasMany(School::class);
    }
}