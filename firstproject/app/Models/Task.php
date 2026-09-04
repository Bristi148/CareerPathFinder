<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Task extends Model
{
    protected $fillable = [
        'application_id',
        'description',
        'due_date',
        'buffer_days',
        'completed',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed' => 'boolean',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function getUrgencyStatusAttribute(): string
    {
        if ($this->completed) {
            return 'completed';
        }

        if (!$this->due_date) {
            return 'upcoming';
        }

        $today = now()->startOfDay();
        $due = $this->due_date->startOfDay();

        if ($due->lessThan($today)) {
            return 'overdue';
        }

        if ($due->diffInDays($today) <= 3) {
            return 'due_soon';
        }

        return 'upcoming';
    }

    public function getBadgeClassAttribute(): string
    {
        return match ($this->urgency_status) {
            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'overdue' => 'bg-rose-50 text-rose-700 border-rose-200',
            'due_soon' => 'bg-amber-50 text-amber-700 border-amber-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public static function autoScheduleForApplication(Application $application): void
    {
        $opportunity = $application->opportunity;
        if (!$opportunity || !$opportunity->deadline) {
            return;
        }

        $deadline = Carbon::parse($opportunity->deadline);

        $templateTasks = [
            [
                'days' => 28,
                'description' => 'Draft & Outline Statement of Purpose (SOP)',
            ],
            [
                'days' => 21,
                'description' => 'Request Recommendation Letters (3 weeks buffer for professors)',
            ],
            [
                'days' => 14,
                'description' => 'Order Official Transcripts & Verify Test Scores',
            ],
            [
                'days' => 7,
                'description' => 'Final Review & Peer Proofreading',
            ],
            [
                'days' => 3,
                'description' => 'Safe Buffer Submission (3 Days Early to prevent server overload)',
            ],
        ];

        foreach ($templateTasks as $template) {
            $dueDate = $deadline->copy()->subDays($template['days']);

            self::firstOrCreate(
                [
                    'application_id' => $application->id,
                    'buffer_days' => $template['days'],
                ],
                [
                    'description' => $template['description'],
                    'due_date' => $dueDate,
                    'completed' => false,
                ]
            );
        }
    }
}
