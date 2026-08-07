<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Opportunity extends Model
{
    use HasFactory;

    protected $fillable = [
        'geo_region_id',
        'title',
        'type',
        'country',
        'funding_amount',
        'deadline',
        'min_gpa',
        'required_field'
    ];

    protected $casts = [
        'funding_amount' => 'decimal:2',
        'min_gpa' => 'decimal:2',
        'deadline' => 'date'
    ];

    public function geoRegion(): BelongsTo
    {
        return $this->belongsTo(GeoRegion::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function report(): HasOne
    {
        return $this->hasOne(Report::class);
    }

    public function successStories(): HasMany
    {
        return $this->hasMany(SuccessStory::class);
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class, 'collection_opportunity');
    }
}
