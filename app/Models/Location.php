<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['province', 'city', 'district', 'postal_code'];

    public function schools()
    {
        return $this->hasMany(School::class);
    }
}