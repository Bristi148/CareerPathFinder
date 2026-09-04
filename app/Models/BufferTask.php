<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class BufferTask extends Model
{
    protected $fillable = [
        'user_id',
        'opportunity_id',
        'bookmark_id',
        'application_id',
        'title',
        'description',
        'due_date',
        'days_before_deadline',
        'is_completed',
        'completed_at',
        'task_type',
    ];

    protected $casts = [
        'due_date' => 'date',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }

    public function bookmark(): BelongsTo
    {
        return $this->belongsTo(Bookmark::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function getUrgencyStatusAttribute(): string
    {
        if ($this->is_completed) {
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

    /**
     * Automatically back-schedules standard sub-tasks with built-in buffer times
     */
    public static function autoScheduleForOpportunity(
        Opportunity $opportunity,
        int $userId,
        ?int $bookmarkId = null,
        ?int $applicationId = null
    ): void {
        if (!$opportunity->deadline) {
            return;
        }

        $deadline = Carbon::parse($opportunity->deadline);

        $templateTasks = [
            [
                'days' => 28,
                'title' => 'Draft & Outline Statement of Purpose (SOP)',
                'description' => 'Write the first draft of your personal statement tailored for ' . $opportunity->organization . '.',
                'type' => 'sop_draft',
            ],
            [
                'days' => 21,
                'title' => 'Request Recommendation Letters (3 weeks buffer)',
                'description' => 'Email professors/managers requesting formal recommendation letters well in advance of the deadline.',
                'type' => 'lor_request',
            ],
            [
                'days' => 14,
                'title' => 'Order Official Transcripts & Verify Test Scores',
                'description' => 'Request official university transcripts and check that GRE/TOEFL/IELTS score reports are dispatched.',
                'type' => 'transcript_order',
            ],
            [
                'days' => 7,
                'title' => 'Final Review & Peer Proofreading',
                'description' => 'Review all application components with mentors or peer reviewers.',
                'type' => 'final_review',
            ],
            [
                'days' => 3,
                'title' => 'Safe Buffer Submission (3 Days Early)',
                'description' => 'Submit complete application 3 days prior to target deadline to avoid server overload.',
                'type' => 'buffer_submission',
            ],
        ];

        foreach ($templateTasks as $template) {
            $dueDate = $deadline->copy()->subDays($template['days']);

            // Avoid creating duplicate task if already scheduled
            self::firstOrCreate(
                [
                    'user_id' => $userId,
                    'opportunity_id' => $opportunity->id,
                    'task_type' => $template['type'],
                ],
                [
                    'bookmark_id' => $bookmarkId,
                    'application_id' => $applicationId,
                    'title' => $template['title'],
                    'description' => $template['description'],
                    'due_date' => $dueDate,
                    'days_before_deadline' => $template['days'],
                    'is_completed' => false,
                ]
            );
        }
    }
}
