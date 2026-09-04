<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Application;
use App\Models\Opportunity;
use App\Models\Profile;
use App\Models\AnalyticsReport;
use Illuminate\Support\Facades\Auth;

class AdminAnalyticsController extends Controller
{
    public function index()
    {
        // 1. Gather live stats
        $totalUsers = User::where('role', 'user')->count();
        $totalApplications = Application::count();
        
        $awardedCount = Application::where('status', 'Awarded')->count();
        $successRate = $totalApplications > 0 ? round(($awardedCount / $totalApplications) * 100, 2) : 0;

        $avgCompletionPercent = round(Profile::avg('completion_percent') ?? 0, 2);

        // 2. Fetch popular opportunities
        $popularOpportunities = Opportunity::withCount('applications')
            ->orderBy('applications_count', 'desc')
            ->take(5)
            ->get();

        // 3. Store in historical logs for reference
        AnalyticsReport::updateOrCreate(
            [
                'admin_id' => Auth::id(),
                'metric_name' => 'total_users_live',
            ],
            [
                'value' => $totalUsers,
                'period_start' => now()->startOfMonth(),
                'period_end' => now(),
            ]
        );

        AnalyticsReport::updateOrCreate(
            [
                'admin_id' => Auth::id(),
                'metric_name' => 'total_applications_live',
            ],
            [
                'value' => $totalApplications,
                'period_start' => now()->startOfMonth(),
                'period_end' => now(),
            ]
        );

        // Retrieve historical report logs
        $historicalReports = AnalyticsReport::where('admin_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.analytics', compact(
            'totalUsers',
            'totalApplications',
            'successRate',
            'avgCompletionPercent',
            'popularOpportunities',
            'historicalReports'
        ));
    }
}
