<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Owned by Bristi — maps to existing opportunities table.
class Opportunity_Bristi extends Model
{
    protected $table = 'opportunities';

    protected $fillable = [
        'geo_region_id',
        'title',
        'type',
        'country',
        'funding_amount',
        'deadline',
        'min_gpa',
        'required_field',
    ];
}
