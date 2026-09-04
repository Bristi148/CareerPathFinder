<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Opportunity;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationTrackerController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $applications = Application::where('user_id', $userId)
            ->with(['opportunity.geoRegion', 'documents', 'tasks'])
            ->orderBy('created_at', 'desc')
            ->get();

        $stages = [
            'Interested' => [
                'name' => 'Interested',
                'description' => 'Target opportunities being considered',
                'badge' => 'bg-slate-100 text-slate-700 border-slate-200',
            ],
            'Applied' => [
                'name' => 'Applied',
                'description' => 'Application submitted and acknowledged',
                'badge' => 'bg-blue-100 text-blue-700 border-blue-200',
            ],
            'Under Review' => [
                'name' => 'Under Review',
                'description' => 'Committee actively evaluating application',
                'badge' => 'bg-purple-100 text-purple-700 border-purple-200',
            ],
            'Interview' => [
                'name' => 'Interview',
                'description' => 'Technical / Panel interview scheduled',
                'badge' => 'bg-amber-100 text-amber-700 border-amber-200',
            ],
            'Awarded' => [
                'name' => 'Awarded / Accepted',
                'description' => 'Offer received / Scholarship awarded 🎉',
                'badge' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            ],
            'Rejected' => [
                'name' => 'Rejected',
                'description' => 'Not selected for this cycle',
                'badge' => 'bg-rose-100 text-rose-700 border-rose-200',
            ],
        ];

        $grouped = [];
        foreach (array_keys($stages) as $stageKey) {
            $grouped[$stageKey] = $applications->where('status', $stageKey)->values();
        }

        $stats = [
            'total' => $applications->count(),
            'active' => $applications->whereNotIn('status', ['Awarded', 'Rejected'])->count(),
            'interviews' => $applications->where('status', 'Interview')->count(),
            'awarded' => $applications->where('status', 'Awarded')->count(),
        ];

        $opportunities = Opportunity::orderBy('title')->get();

        // Auto-seed default opportunity if system has 0 listings
        if ($opportunities->isEmpty()) {
            $defaultOpp = Opportunity::create([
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
            $opportunities = Opportunity::where('id', $defaultOpp->id)->get();
        }

        return view('applications.tracker', compact('stages', 'grouped', 'stats', 'opportunities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'opportunity_id' => ['required', 'exists:opportunities,id'],
            'status' => ['required', 'string', 'max:50'],
            'submitted_date' => ['nullable', 'date'],
        ]);

        $application = Application::create([
            'user_id' => Auth::id(),
            'opportunity_id' => $validated['opportunity_id'],
            'status' => $validated['status'],
            'submitted_date' => $validated['submitted_date'] ?? null,
        ]);

        Task::autoScheduleForApplication($application);

        return redirect()->route('applications.tracker')->with('success', "Application added to pipeline.");
    }

    public function updateStatus(Request $request, Application $application)
    {
        abort_if($application->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'status' => ['required', 'string', 'max:50'],
        ]);

        $application->update(['status' => $validated['status']]);

        return redirect()->route('applications.tracker')->with('success', "Application stage updated.");
    }

    public function destroy(Application $application)
    {
        abort_if($application->user_id !== Auth::id(), 403);

        $application->tasks()->delete();
        $application->delete();

        return redirect()->route('applications.tracker')->with('success', "Application removed from pipeline.");
    }
}
