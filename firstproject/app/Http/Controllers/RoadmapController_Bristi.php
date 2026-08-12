<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\RoadmapStep_Bristi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Career Roadmap Generator — owned by Bristi.
 *
 * Purpose: based on the user's career goal, generate a step-by-step path
 * (courses, internships, competitions, scholarships) to pursue, in order.
 * Uses the existing `roadmap_steps` table (profile_id, step_order, type,
 * title, status).
 *
 * TODO (Bristi):
 * - Decide how steps get generated — a fixed template per career goal
 *   keyword, or something smarter. Keep it simple to start.
 * - Build addStep() to let a user (or the generator) insert steps.
 * - Replace the placeholder view content below with the real roadmap
 *   display (e.g. a vertical timeline of steps with status badges).
 */
class RoadmapController_Bristi extends Controller
{
    public function show()
    {
        $profile = Profile::where('user_id', Auth::id())->first();
        $steps = $profile
            ? RoadmapStep_Bristi::where('profile_id', $profile->id)->orderBy('step_order')->get()
            : collect();

        return view('roadmap-bristi.index', compact('profile', 'steps'));
    }

    public function addStep(Request $request)
    {
        $profile = Profile::firstOrCreate(['user_id' => Auth::id()]);

        RoadmapStep_Bristi::create([
            'profile_id' => $profile->id,
            'step_order' => RoadmapStep_Bristi::where('profile_id', $profile->id)->count() + 1,
            'type' => $request->type,
            'title' => $request->title,
            'status' => 'pending',
        ]);

        return redirect()->route('roadmap-bristi.show');
    }
}
