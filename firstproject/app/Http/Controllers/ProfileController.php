<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\WorkExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = Profile::firstOrCreate(['user_id' => Auth::id()]);
        $profile->load('educations', 'skills', 'workExperiences');

        return view('profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = Profile::firstOrCreate(['user_id' => Auth::id()]);

        $profile->update([
            'career_goal' => $request->career_goal,
            'language_proficiency' => $request->language_proficiency,
            'academic_level' => $request->academic_level,
            'field_of_study' => $request->field_of_study,
            'nationality' => $request->nationality,
            'career_interests' => $request->career_interests,
        ]);

        $this->recalculateCompletion($profile);

        return redirect()->route('profile.edit')->with('status', 'Profile updated.');
    }

    public function addEducation(Request $request)
    {
        $profile = Profile::firstOrCreate(['user_id' => Auth::id()]);

        Education::create([
            'profile_id' => $profile->id,
            'institution' => $request->institution,
            'degree' => $request->degree,
            'gpa' => $request->gpa,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        $this->recalculateCompletion($profile);

        return redirect()->route('profile.edit');
    }

    public function addSkill(Request $request)
    {
        $profile = Profile::firstOrCreate(['user_id' => Auth::id()]);

        Skill::create([
            'profile_id' => $profile->id,
            'name' => $request->name,
            'level' => $request->level,
        ]);

        $this->recalculateCompletion($profile);

        return redirect()->route('profile.edit');
    }

    public function addWorkExperience(Request $request)
    {
        $profile = Profile::firstOrCreate(['user_id' => Auth::id()]);

        WorkExperience::create([
            'profile_id' => $profile->id,
            'company' => $request->company,
            'role' => $request->role,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        $this->recalculateCompletion($profile);

        return redirect()->route('profile.edit');
    }

    private function recalculateCompletion(Profile $profile)
    {
        $profile->load('educations', 'skills', 'workExperiences');

        $checks = [
            !empty($profile->career_goal),
            !empty($profile->language_proficiency),
            $profile->educations->count() > 0,
            $profile->skills->count() > 0,
            $profile->workExperiences->count() > 0,
        ];

        $percent = (int) round((count(array_filter($checks)) / count($checks)) * 100);
        $profile->update(['completion_percent' => $percent]);
    }
}
