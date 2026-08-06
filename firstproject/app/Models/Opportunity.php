<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    protected $fillable = [
        'title',
        'type',
        'organization',
        'description',
        'location',
        'country',
        'funding_amount',
        'required_field',
        'min_gpa',
        'deadline',
        'organization_type',
        'work_mode',
        'link',
    ];

    protected $casts = [
        'deadline' => 'date',
        'funding_amount' => 'decimal:2',
        'min_gpa' => 'decimal:2',
    ];

    public static function availableTypes(): array
    {
        return [
            'Scholarship',
            'Internship',
            'Job',
            'Fellowship',
            'Grant',
            'Competition',
            'Training Program',
        ];
    }

    public function scopeSearch($query, ?string $search = null)
    {
        if (blank($search)) {
            return $query;
        }

        return $query->where(function ($subQuery) use ($search): void {
            $subQuery->where('title', 'like', "%{$search}%")
                ->orWhere('organization', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%")
                ->orWhere('type', 'like', "%{$search}%");
        });
    }

    public function scopeOfType($query, ?string $type = null)
    {
        if (blank($type)) {
            return $query;
        }

        return $query->where('type', $type);
    }

    public function scopeFilter($query, array $filters = [])
    {
        if (! empty($filters['country'])) {
            $query->where('country', 'like', '%' . trim($filters['country']) . '%');
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['funding_amount_min'])) {
            $query->where('funding_amount', '>=', (float) $filters['funding_amount_min']);
        }

        if (! empty($filters['required_field'])) {
            $query->where('required_field', 'like', '%' . trim($filters['required_field']) . '%');
        }

        if (! empty($filters['min_gpa'])) {
            $query->where('min_gpa', '<=', (float) $filters['min_gpa']);
        }

        if (! empty($filters['deadline_before'])) {
            $query->where('deadline', '<=', $filters['deadline_before']);
        }

        if (! empty($filters['organization_type'])) {
            $query->where('organization_type', $filters['organization_type']);
        }

        if (! empty($filters['work_mode'])) {
            $query->where('work_mode', $filters['work_mode']);
        }

        return $query;
    }

    public function getEligibilityStatusFor(Profile $profile): array
    {
        $profileSkills = $profile->skills()->pluck('name')->map(fn ($value) => strtolower((string) $value))->all();
        $profileDegrees = $profile->educations()->pluck('degree')->filter()->map(fn ($value) => strtolower((string) $value))->all();
        $profileGpa = $profile->educations()->get()->pluck('gpa')->filter()->first();
        $profileField = strtolower((string) $profile->field_of_study);

        $score = 0;
        $reasons = [];

        if (! empty($this->required_field)) {
            $requiredField = strtolower((string) $this->required_field);
            if (str_contains($profileField, $requiredField) || str_contains($requiredField, $profileField)) {
                $score += 2;
                $reasons[] = 'Field of study matches the requirement.';
            } else {
                $reasons[] = 'Field of study does not match the requirement.';
            }
        }

        if (! empty($this->min_gpa)) {
            $requiredGpa = (float) $this->min_gpa;
            if ($profileGpa !== null && $profileGpa >= $requiredGpa) {
                $score += 2;
                $reasons[] = 'GPA meets the requirement.';
            } else {
                $reasons[] = 'GPA is below the minimum requirement.';
            }
        }

        if (! empty($this->required_field) && ! empty($profileSkills)) {
            $hasRelevantSkill = collect($profileSkills)->contains(fn ($skill) => str_contains($skill, strtolower((string) $this->required_field)) || str_contains(strtolower((string) $this->required_field), $skill));
            if ($hasRelevantSkill) {
                $score += 1;
                $reasons[] = 'Relevant skill found in your profile.';
            } else {
                $reasons[] = 'No matching skill was found for this requirement.';
            }
        }

        if (! empty($profileDegrees)) {
            $score += 1;
            $reasons[] = 'Education details are available in your profile.';
        }

        if ($score >= 4) {
            $status = 'Qualify';
        } elseif ($score >= 2) {
            $status = 'Partially qualify';
        } else {
            $status = 'Do not qualify';
        }

        return ['status' => $status, 'score' => $score, 'reasons' => $reasons];
    }

    public function scopeRecommendedFor($query, ?Profile $profile = null)
    {
        if (! $profile) {
            return $query->orderByDesc('created_at');
        }

        $profileText = collect([
            $profile->career_goal,
            $profile->academic_level,
            $profile->field_of_study,
            $profile->career_interests,
            $profile->nationality,
            $profile->language_proficiency,
        ])->filter()->map(fn ($value) => strtolower((string) $value))->implode(' ');

        $skillTokens = $profile->skills->pluck('name')->filter()->map(fn ($value) => strtolower((string) $value))->all();
        $profileTerms = preg_split('/[^a-z0-9]+/', $profileText) ?: [];
        $profileTerms = array_values(array_filter($profileTerms));

        $term = $profileTerms[0] ?? '';
        $pattern = "%{$term}%";

        return $query->select('opportunities.*')
            ->selectRaw("(
                CASE
                    WHEN LOWER(opportunities.title) LIKE ? THEN 3 ELSE 0 END
                    + CASE
                        WHEN LOWER(opportunities.description) LIKE ? THEN 2 ELSE 0 END
                    + CASE
                        WHEN LOWER(opportunities.type) LIKE ? THEN 2 ELSE 0 END
                    + CASE
                        WHEN LOWER(opportunities.organization) LIKE ? THEN 1 ELSE 0 END
                ) AS recommendation_score", [$pattern, $pattern, $pattern, $pattern])
            ->orderByDesc('recommendation_score')
            ->orderByDesc('created_at');
    }
}
