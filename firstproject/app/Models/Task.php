<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'description',
        'due_date',
        'buffer_days',
        'completed'
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed' => 'boolean'
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
