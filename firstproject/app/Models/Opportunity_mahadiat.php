<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opportunity_mahadiat extends Model
{
    use HasFactory;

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

    protected $casts = [
        'deadline' => 'date',
        'funding_amount' => 'decimal:2',
        'min_gpa' => 'decimal:2',
    ];
}
