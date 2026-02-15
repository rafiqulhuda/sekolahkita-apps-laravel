<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecommendationResult extends Model
{
    protected $fillable = ['recommendation_id', 'school_id', 'score', 'rank_order'];

    public function recommendation()
    {
        return $this->belongsTo(Recommendation::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}