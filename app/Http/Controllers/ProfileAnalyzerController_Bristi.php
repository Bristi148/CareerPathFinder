<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

/**
 * AI Profile Analyzer — owned by Bristi.
 *
 * Purpose: analyzes the logged-in user's profile against an opportunity's
 * requirements and highlights missing qualifications/skills.
 *
 * TODO (Bristi):
 * - Decide what it compares against — a specific Opportunity (once that
 *   feature exists) or a general "target role" the user picks.
 * - Build the actual gap-analysis logic (compare $profile->skills against
 *   a target list, work out what's missing).
 * - Replace the placeholder view content below with the real results page.
 */
class ProfileAnalyzerController_Bristi extends Controller
{
    public function show()
    {
        $profile = Profile::with('educations', 'skills', 'workExperiences')
            ->where('user_id', Auth::id())
            ->first();

        return view('profile-analyzer-bristi.index', compact('profile'));
    }
}
