<?php

namespace App\Http\Controllers;

use App\Models\Opportunity_mahadiat;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EligibilityController_mahadiat extends Controller
{
    /**
     * Check user eligibility against a specific opportunity's requirements.
     */
    public function check($opportunityId = 1)
    {
        $userId = Auth::id();

        $opportunity = Opportunity_mahadiat::find($opportunityId);
        if (!$opportunity) {
            $opportunity = Opportunity_mahadiat::first();
        }
        if (!$opportunity) {
            $opportunity = Opportunity_mahadiat::create([
                'title' => 'Global STEM Excellence Scholarship',
                'organization' => 'Stanford University',
                'category' => 'Scholarship',
                'type' => 'Scholarship',
                'description' => 'Full tuition coverage and monthly stipend for international STEM students.',
                'min_gpa' => 3.50,
                'required_field' => 'Computer Science',
                'deadline' => now()->addMonths(3)->toDateString(),
                'funding_amount' => 45000.00,
                'country' => 'United States',
                'location' => 'United States',
            ]);
        }

        $profile = Profile::firstOrCreate(['user_id' => $userId]);
        $profile->load('educations', 'skills', 'workExperiences');

        // Extract user attributes
        $careerGoal = strtolower($profile->career_goal ?? '');
        $userSkills = $profile ? $profile->skills->pluck('name')->map(fn($s) => strtolower($s))->toArray() : [];
        $userDegrees = $profile ? $profile->educations->pluck('degree')->filter()->map(fn($d) => strtolower($d))->toArray() : [];
        $highestGpa = $profile && $profile->educations->count() > 0 ? (float) $profile->educations->max('gpa') : null;
        $workRoles = $profile ? $profile->workExperiences->pluck('role')->filter()->map(fn($r) => strtolower($r))->toArray() : [];
        $profileCompletion = $profile ? (int) $profile->completion_percent : 0;

        $rules = [];
        $passedCount = 0;
        $totalRules = 0;

        // -------------------------------------------------------------
        // Rule 1: Academic GPA Requirement
        // -------------------------------------------------------------
        $totalRules++;
        $requiredGpa = $opportunity->min_gpa ? (float) $opportunity->min_gpa : null;

        if (is_null($requiredGpa) || $requiredGpa == 0) {
            $passedCount++;
            $rules[] = [
                'name'        => 'Academic GPA Requirement',
                'required'    => 'No Minimum GPA Specified',
                'user_status' => $highestGpa ? 'Your GPA: ' . number_format($highestGpa, 2) : 'No GPA on record',
                'status'      => 'pass',
                'message'     => 'Open eligibility with no minimum GPA threshold.',
            ];
        } elseif (!is_null($highestGpa)) {
            if ($highestGpa >= $requiredGpa) {
                $passedCount++;
                $rules[] = [
                    'name'        => 'Academic GPA Requirement',
                    'required'    => 'Minimum GPA: ' . number_format($requiredGpa, 2),
                    'user_status' => 'Your Highest GPA: ' . number_format($highestGpa, 2),
                    'status'      => 'pass',
                    'message'     => 'Your GPA satisfies the minimum academic threshold.',
                ];
            } else {
                $diff = number_format($requiredGpa - $highestGpa, 2);
                $rules[] = [
                    'name'        => 'Academic GPA Requirement',
                    'required'    => 'Minimum GPA: ' . number_format($requiredGpa, 2),
                    'user_status' => 'Your Highest GPA: ' . number_format($highestGpa, 2),
                    'status'      => 'fail',
                    'message'     => "Your GPA is {$diff} points below the required minimum of " . number_format($requiredGpa, 2) . '.',
                ];
            }
        } else {
            $rules[] = [
                'name'        => 'Academic GPA Requirement',
                'required'    => 'Minimum GPA: ' . number_format($requiredGpa, 2),
                'user_status' => 'No GPA recorded in profile',
                'status'      => 'warning',
                'message'     => 'Please add your education GPA in your profile to verify compliance.',
            ];
        }

        // -------------------------------------------------------------
        // Rule 2: Field of Study / Academic Discipline
        // -------------------------------------------------------------
        $totalRules++;
        $requiredField = strtolower($opportunity->required_field ?? '');

        if (empty($requiredField)) {
            $passedCount++;
            $rules[] = [
                'name'        => 'Field of Study / Discipline',
                'required'    => 'Open to All Disciplines',
                'user_status' => !empty($careerGoal) ? 'Career Goal: ' . ucfirst($careerGoal) : 'General Profile',
                'status'      => 'pass',
                'message'     => 'No restriction on academic discipline.',
            ];
        } else {
            $fieldMatched = false;
            $matchSource = '';

            if (!empty($careerGoal) && (str_contains($careerGoal, $requiredField) || str_contains($requiredField, $careerGoal))) {
                $fieldMatched = true;
                $matchSource = 'Career Goal (' . $profile->career_goal . ')';
            } else {
                foreach ($userDegrees as $deg) {
                    if (str_contains($deg, $requiredField) || str_contains($requiredField, $deg)) {
                        $fieldMatched = true;
                        $matchSource = 'Academic Degree (' . ucfirst($deg) . ')';
                        break;
                    }
                }
            }

            if (!$fieldMatched) {
                foreach ($workRoles as $role) {
                    if (str_contains($role, $requiredField) || str_contains($requiredField, $role)) {
                        $fieldMatched = true;
                        $matchSource = 'Work Experience Role (' . ucfirst($role) . ')';
                        break;
                    }
                }
            }

            if ($fieldMatched) {
                $passedCount++;
                $rules[] = [
                    'name'        => 'Field of Study / Discipline',
                    'required'    => 'Required Field: ' . $opportunity->required_field,
                    'user_status' => 'Matched via ' . $matchSource,
                    'status'      => 'pass',
                    'message'     => 'Your profile aligns with the target field of study.',
                ];
            } else {
                $rules[] = [
                    'name'        => 'Field of Study / Discipline',
                    'required'    => 'Required Field: ' . $opportunity->required_field,
                    'user_status' => !empty($careerGoal) ? 'Your Focus: ' . ucfirst($careerGoal) : 'No matching degree/goal logged',
                    'status'      => 'warning',
                    'message'     => 'Your recorded focus does not directly match "' . $opportunity->required_field . '".',
                ];
            }
        }

        // -------------------------------------------------------------
        // Rule 3: Application Deadline Validity
        // -------------------------------------------------------------
        $totalRules++;
        if (is_null($opportunity->deadline)) {
            $passedCount++;
            $rules[] = [
                'name'        => 'Application Deadline Status',
                'required'    => 'Rolling / Open Basis',
                'user_status' => 'Applications Open Now',
                'status'      => 'pass',
                'message'     => 'This opportunity accepts applications continuously.',
            ];
        } else {
            $deadlineDate = Carbon::parse($opportunity->deadline);
            if ($deadlineDate->isFuture() || $deadlineDate->isToday()) {
                $passedCount++;
                $rules[] = [
                    'name'        => 'Application Deadline Status',
                    'required'    => 'Deadline: ' . $deadlineDate->format('M d, Y'),
                    'user_status' => 'Closes ' . $deadlineDate->diffForHumans(),
                    'status'      => 'pass',
                    'message'     => 'Applications are currently open and active.',
                ];
            } else {
                $rules[] = [
                    'name'        => 'Application Deadline Status',
                    'required'    => 'Deadline: ' . $deadlineDate->format('M d, Y'),
                    'user_status' => 'Expired ' . $deadlineDate->diffForHumans(),
                    'status'      => 'fail',
                    'message'     => 'The deadline for this opportunity has already passed.',
                ];
            }
        }

        // -------------------------------------------------------------
        // Rule 4: Profile Records & Skills Verification
        // -------------------------------------------------------------
        $totalRules++;
        if (count($userSkills) > 0 || $profileCompletion >= 50) {
            $passedCount++;
            $rules[] = [
                'name'        => 'Profile Completeness & Skills Log',
                'required'    => 'Indexed Profile & Skill Records',
                'user_status' => count($userSkills) . ' skill(s) & ' . $profileCompletion . '% completed',
                'status'      => 'pass',
                'message'     => 'Your profile contains sufficient background details.',
            ];
        } else {
            $rules[] = [
                'name'        => 'Profile Completeness & Skills Log',
                'required'    => 'Indexed Profile & Skill Records',
                'user_status' => 'Incomplete Profile (' . $profileCompletion . '%)',
                'status'      => 'warning',
                'message'     => 'Complete your profile to increase evaluation confidence.',
            ];
        }

        // Calculate overall score percentage
        $percentage = (int) round(($passedCount / $totalRules) * 100);

        // Determine Overall Category Status
        $failCount = count(array_filter($rules, fn($r) => $r['status'] === 'fail'));
        $warningCount = count(array_filter($rules, fn($r) => $r['status'] === 'warning'));

        if ($failCount === 0 && $warningCount === 0) {
            $overallStatus = 'Eligible';
            $badgeBg = 'bg-emerald-500 text-white border-emerald-600';
            $bannerBg = 'bg-emerald-50 border-emerald-200 text-emerald-900';
            $progressBg = 'bg-emerald-500';
        } elseif ($failCount === 0 || $percentage >= 50) {
            $overallStatus = 'Partially Eligible';
            $badgeBg = 'bg-amber-500 text-white border-amber-600';
            $bannerBg = 'bg-amber-50 border-amber-200 text-amber-900';
            $progressBg = 'bg-amber-500';
        } else {
            $overallStatus = 'Ineligible';
            $badgeBg = 'bg-rose-600 text-white border-rose-700';
            $bannerBg = 'bg-rose-50 border-rose-200 text-rose-900';
            $progressBg = 'bg-rose-600';
        }

        return view('eligibility-mahadiat.check', [
            'opportunity'   => $opportunity,
            'rules'         => $rules,
            'passedCount'   => $passedCount,
            'totalRules'    => $totalRules,
            'percentage'    => $percentage,
            'overallStatus' => $overallStatus,
            'badgeBg'       => $badgeBg,
            'bannerBg'      => $bannerBg,
            'progressBg'    => $progressBg,
            'profile'       => $profile,
            'highestGpa'    => $highestGpa,
            'userId'        => $userId,
        ]);
    }
}
