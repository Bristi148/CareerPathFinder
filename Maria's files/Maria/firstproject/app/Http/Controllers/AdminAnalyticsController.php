<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Application;
use App\Models\Opportunity;
use App\Models\Profile;
use App\Models\AnalyticsReport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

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

        // 3. Store in historical logs for reference (checking table schema columns defensively)
        $userIdCol = Schema::hasColumn('analytics_reports', 'admin_id') ? 'admin_id' : 'user_id';
        $valCol = Schema::hasColumn('analytics_reports', 'value') ? 'value' : 'metric_value';
        $hasPeriodCols = Schema::hasColumn('analytics_reports', 'period_start');

        $userLogData = [
            $valCol => (string) $totalUsers,
        ];
        if ($hasPeriodCols) {
            $userLogData['period_start'] = now()->startOfMonth();
            $userLogData['period_end'] = now();
        }

        AnalyticsReport::updateOrCreate(
            [
                $userIdCol => Auth::id(),
                'metric_name' => 'total_users_live',
            ],
            $userLogData
        );

        $appLogData = [
            $valCol => (string) $totalApplications,
        ];
        if ($hasPeriodCols) {
            $appLogData['period_start'] = now()->startOfMonth();
            $appLogData['period_end'] = now();
        }

        AnalyticsReport::updateOrCreate(
            [
                $userIdCol => Auth::id(),
                'metric_name' => 'total_applications_live',
            ],
            $appLogData
        );

        // Retrieve historical report logs
        $historicalReports = AnalyticsReport::where($userIdCol, Auth::id())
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
