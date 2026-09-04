<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opportunity extends Model
{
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

    public function geoRegion(): BelongsTo
    {
        return $this->belongsTo(GeoRegion::class);
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class, 'collection_opportunity');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function successStories(): HasMany
    {
        return $this->hasMany(SuccessStory::class);
    }

    public function getDaysRemainingAttribute(): ?int
    {
        if (!$this->deadline) {
            return null;
        }
        return (int) now()->startOfDay()->diffInDays($this->deadline->startOfDay(), false);
    }
}
