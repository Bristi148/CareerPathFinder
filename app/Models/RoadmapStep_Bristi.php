<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Owned by Bristi — maps to the existing roadmap_steps table.
class RoadmapStep_Bristi extends Model
{
    protected $table = 'roadmap_steps';

    protected $fillable = ['profile_id', 'step_order', 'type', 'title', 'status'];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}
