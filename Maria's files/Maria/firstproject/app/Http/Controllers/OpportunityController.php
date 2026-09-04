<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use App\Models\Application;
use App\Models\SuccessStory;
use App\Models\GeoRegion;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OpportunityController extends Controller
{
    public function index(Request $request)
    {
        $query = Opportunity::with('geoRegion');

        // Apply filters
        if ($request->filled('geo_region_id')) {
            $query->where('geo_region_id', $request->geo_region_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%")
                  ->orWhere('required_field', 'like', "%{$search}%");
            });
        }

        $opportunities = $query->paginate(10);
        $geoRegions = GeoRegion::all();

        return view('opportunities.index', compact('opportunities', 'geoRegions'));
    }

    public function show($id)
    {
        $opportunity = Opportunity::with('geoRegion', 'report', 'successStories.user')
            ->findOrFail($id);

        // Check if current user has an application outcome submitted
        $application = Application::where('user_id', Auth::id())
            ->where('opportunity_id', $id)
            ->first();

        // Unlock report if user has submitted an outcome (e.g., status is 'Awarded' or 'Rejected')
        $isUnlocked = false;
        if ($application && in_array($application->status, ['Awarded', 'Rejected'])) {
            $isUnlocked = true;
        }

        return view('opportunities.show', compact('opportunity', 'application', 'isUnlocked'));
    }

    public function submitOutcome(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:Interested,Applied,Under Review,Interview,Awarded,Rejected',
        ]);

        $application = Application::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'opportunity_id' => $id,
            ],
            [
                'status' => $request->status,
                'submitted_date' => in_array($request->status, ['Awarded', 'Rejected', 'Applied']) ? now()->toDateString() : null,
            ]
        );

        // Trigger Notification alert (Feature 18)
        $message = "You updated your application status for '{$application->opportunity->title}' to '{$request->status}'.";
        
        Notification::create([
            'user_id' => Auth::id(),
            'message' => $message,
            'channel' => 'in-app',
            'sent_at' => now(),
            'is_read' => false,
        ]);

        // Send a mocked email notification (Feature 18 log simulation)
        \Illuminate\Support\Facades\Log::info("Mock Email Sent to " . Auth::user()->email . ": " . $message);

        return redirect()->route('opportunities.show', $id)
            ->with('status', 'Your application outcome has been recorded. Reports are now unlocked if applicable!');
    }

    public function submitSuccessStory(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|min:10',
        ]);

        SuccessStory::create([
            'opportunity_id' => $id,
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        // Trigger notification
        Notification::create([
            'user_id' => Auth::id(),
            'message' => "Your success story for '" . Opportunity::find($id)->title . "' has been published successfully!",
            'channel' => 'in-app',
            'sent_at' => now(),
            'is_read' => false,
        ]);

        return redirect()->route('opportunities.show', $id)
            ->with('status', 'Thank you for sharing your journey! Your success story has been published.');
    }
}
