<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Opportunity extends Model
{
    protected $table = 'opportunities';

    protected $fillable = [
        'title',
        'organization',
        'category',
        'type',
        'geo_region_id',
        'description',
        'requirements',
        'deadline',
        'country',
        'location',
        'funding_amount',
        'min_gpa',
        'required_field',
        'application_url',
        'badge_color',
    ];

    protected $casts = [
        'deadline' => 'date',
        'requirements' => 'array',
        'funding_amount' => 'decimal:2',
        'min_gpa' => 'decimal:2',
    ];

    public function geoRegion(): BelongsTo
    {
        return $this->belongsTo(GeoRegion::class, 'geo_region_id');
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class, 'collection_opportunity');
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

    public function getDaysRemainingAttribute(): ?int
    {
        if (!$this->deadline) {
            return null;
        }
        return (int) now()->startOfDay()->diffInDays(Carbon::parse($this->deadline)->startOfDay(), false);
    }

    public function getTypeAttribute(): string
    {
        return $this->attributes['type'] ?? $this->attributes['category'] ?? 'Scholarship';
    }
}
