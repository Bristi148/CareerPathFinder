<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnalyticsReport extends Model
{
    use HasFactory;

    protected $table = 'analytics_reports';

    protected $fillable = [
        'user_id',
        'admin_id',
        'metric_name',
        'metric_value',
        'value',
        'period_start',
        'period_end'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'period_start' => 'datetime',
        'period_end' => 'datetime',
    ];

    public function getValueAttribute()
    {
        return $this->attributes['value'] ?? $this->attributes['metric_value'] ?? '0';
    }

    public function getAdminIdAttribute()
    {
        return $this->attributes['admin_id'] ?? $this->attributes['user_id'] ?? null;
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
