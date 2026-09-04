<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'opportunity_id',
        'status',
        'submitted_date',
    ];

    protected $casts = [
        'submitted_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function getDaysRemainingAttribute(): ?int
    {
        return $this->opportunity?->days_remaining;
    }

    public function getReadinessAuditAttribute(): array
    {
        $docNames = $this->documents->pluck('name')->map(fn($n) => strtolower($n))->toArray();

        $expectedDocs = [
            'resume' => 'Resume / CV',
            'sop' => 'Statement of Purpose (SOP)',
            'recommendation' => 'Recommendation Letter (LOR)',
            'transcript' => 'Academic Transcript',
        ];

        $missingDocs = [];
        $attachedDocs = [];

        foreach ($expectedDocs as $key => $label) {
            $found = false;
            foreach ($docNames as $name) {
                if (str_contains($name, $key)) {
                    $found = true;
                    break;
                }
            }
            if ($found) {
                $attachedDocs[] = $label;
            } else {
                $missingDocs[] = $label;
            }
        }

        $totalTasks = $this->tasks->count();
        $completedTasks = $this->tasks->where('completed', true)->count();
        $pendingTasks = $this->tasks->where('completed', false)->values();

        $docScore = (count($attachedDocs) / count($expectedDocs)) * 50;
        $submittedScore = $this->submitted_date ? 25 : 0;
        $taskScore = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 25 : 25;

        $totalScore = (int) round($docScore + $submittedScore + $taskScore);
        $totalScore = min(100, max(0, $totalScore));

        $statusText = match (true) {
            $totalScore === 100 => 'Ready to Submit',
            $totalScore >= 75 => 'Almost Ready',
            $totalScore >= 40 => 'In Progress',
            default => 'Action Required',
        };

        return [
            'percentage' => $totalScore,
            'status' => $statusText,
            'attached_docs' => $attachedDocs,
            'missing_docs' => $missingDocs,
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'pending_tasks' => $pendingTasks,
        ];
    }
}
