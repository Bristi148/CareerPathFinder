<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'opportunity_id',
        'acceptance_rate',
        'avg_gpa',
        'common_essay_prompts',
        'interview_experiences'
    ];

    protected $casts = [
        'acceptance_rate' => 'decimal:2',
        'avg_gpa' => 'decimal:2'
    ];

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }
}
