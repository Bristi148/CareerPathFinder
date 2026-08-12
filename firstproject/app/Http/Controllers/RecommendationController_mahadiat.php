<?php

namespace App\Http\Controllers;

use App\Models\Opportunity_mahadiat;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecommendationController_mahadiat extends Controller
{
    /**
     * Calculate and display personalized opportunity recommendations for logged in user.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // 1. Fetch logged-in user profile with educations, skills, work experiences
        $profile = Profile::where('user_id', $userId)
            ->with(['educations', 'skills', 'workExperiences'])
            ->first();

        // Extract user metrics for matching
        $careerGoal = strtolower($profile->career_goal ?? '');
        $userSkills = $profile ? $profile->skills->pluck('name')->map(fn($s) => strtolower($s))->toArray() : [];
        $userDegrees = $profile ? $profile->educations->pluck('degree')->filter()->map(fn($d) => strtolower($d))->toArray() : [];
        $highestGpa = $profile && $profile->educations->count() > 0 ? (float) $profile->educations->max('gpa') : null;
        $workRoles = $profile ? $profile->workExperiences->pluck('role')->filter()->map(fn($r) => strtolower($r))->toArray() : [];
        $profileCompletion = $profile ? (int) $profile->completion_percent : 0;

        // Fetch opportunities
        $query = Opportunity_mahadiat::query();

        if ($request->filled('type') && $request->input('type') !== 'all') {
            $query->where('type', $request->input('type'));
        }

        $allOpportunities = $query->get();

        // Calculate score for each opportunity
        $recommendations = $allOpportunities->map(function ($op) use ($careerGoal, $userSkills, $userDegrees, $highestGpa, $workRoles, $profileCompletion) {
            $score = 0;
            $reasons = [];

            $requiredField = strtolower($op->required_field ?? '');
            $title = strtolower($op->title ?? '');

            // Criteria 1: Field of Study / Career Goal Match (35 Points Max)
            $fieldMatched = false;
            if (!empty($requiredField)) {
                if (!empty($careerGoal) && (str_contains($careerGoal, $requiredField) || str_contains($requiredField, $careerGoal))) {
                    $score += 35;
                    $fieldMatched = true;
                    $reasons[] = 'Career Goal Match (' . $op->required_field . ')';
                } else {
                    foreach ($userDegrees as $deg) {
                        if (str_contains($deg, $requiredField) || str_contains($requiredField, $deg)) {
                            $score += 30;
                            $fieldMatched = true;
                            $reasons[] = 'Academic Degree Match (' . $op->required_field . ')';
                            break;
                        }
                    }
                }

                if (!$fieldMatched) {
                    foreach ($workRoles as $role) {
                        if (str_contains($role, $requiredField) || str_contains($requiredField, $role)) {
                            $score += 25;
                            $fieldMatched = true;
                            $reasons[] = 'Work Experience Match';
                            break;
                        }
                    }
                }
            }

            if (!$fieldMatched) {
                // General field match fallback score
                $score += 15;
            }

            // Criteria 2: Academic GPA Eligibility (25 Points Max)
            if (is_null($op->min_gpa) || (float)$op->min_gpa == 0) {
                $score += 25;
                $reasons[] = 'No GPA Restriction';
            } elseif (!is_null($highestGpa)) {
                if ($highestGpa >= (float)$op->min_gpa) {
                    $score += 25;
                    $reasons[] = 'GPA Eligible (' . number_format($highestGpa, 2) . ' >= ' . number_format($op->min_gpa, 2) . ')';
                } else {
                    // Partial credit if close to GPA requirement
                    $diff = (float)$op->min_gpa - $highestGpa;
                    if ($diff <= 0.3) {
                        $score += 12;
                        $reasons[] = 'GPA Competitive';
                    }
                }
            } else {
                $score += 15; // default fallback if user hasn't added GPA
            }

            // Criteria 3: Skill & Keyword Alignment (25 Points Max)
            $matchedSkillsCount = 0;
            if (!empty($userSkills)) {
                foreach ($userSkills as $skill) {
                    if (!empty($skill) && (str_contains($title, $skill) || str_contains($requiredField, $skill))) {
                        $matchedSkillsCount++;
                    }
                }
            }

            if ($matchedSkillsCount > 0) {
                $skillScore = min(25, $matchedSkillsCount * 12);
                $score += $skillScore;
                $reasons[] = $matchedSkillsCount . ' Skill(s) Aligned';
            } else {
                $score += 10;
            }

            // Criteria 4: Base Alignment & Profile Completeness (15 Points Max)
            $completenessBonus = min(15, (int)($profileCompletion * 0.15));
            $score += max(10, $completenessBonus);

            // Cap total score to 100%
            $finalScore = min(99, max(45, (int) round($score)));

            // Rating category label & color indicator
            if ($finalScore >= 80) {
                $matchLevel = 'High Match';
                $badgeBg = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                $gaugeBg = 'bg-emerald-500';
            } elseif ($finalScore >= 65) {
                $matchLevel = 'Strong Match';
                $badgeBg = 'bg-indigo-50 text-indigo-700 border-indigo-200';
                $gaugeBg = 'bg-indigo-500';
            } else {
                $matchLevel = 'Good Match';
                $badgeBg = 'bg-blue-50 text-blue-700 border-blue-200';
                $gaugeBg = 'bg-blue-500';
            }

            $op->match_score = $finalScore;
            $op->match_level = $matchLevel;
            $op->badge_bg = $badgeBg;
            $op->gauge_bg = $gaugeBg;
            $op->match_reasons = array_unique($reasons);

            return $op;
        });

        // Sort by match_score descending
        $sortedRecommendations = $recommendations->sortByDesc('match_score')->values();

        // Categorized counts
        $categories = [
            'Scholarship',
            'Internship',
            'Job',
            'Fellowship',
            'Grant',
            'Competition',
            'Training Program'
        ];

        return view('recommendations-mahadiat.index', [
            'recommendations'   => $sortedRecommendations,
            'profile'           => $profile,
            'highestGpa'        => $highestGpa,
            'userSkills'        => $userSkills,
            'categories'        => $categories,
            'activeType'        => $request->input('type', 'all'),
            'userId'            => $userId,
        ]);
    }
}
