<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressAssistantController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $applications = Application::where('user_id', $userId)
            ->with(['opportunity', 'documents', 'tasks'])
            ->orderBy('created_at', 'desc')
            ->get();

        $readyCount = $applications->filter(fn($a) => $a->readiness_audit['percentage'] === 100)->count();
        $inProgressCount = $applications->filter(fn($a) => $a->readiness_audit['percentage'] < 100 && $a->readiness_audit['percentage'] >= 40)->count();
        $actionRequiredCount = $applications->filter(fn($a) => $a->readiness_audit['percentage'] < 40)->count();

        return view('progress-assistant.index', compact('applications', 'readyCount', 'inProgressCount', 'actionRequiredCount'));
    }

    public function show(Application $application)
    {
        abort_if($application->user_id !== Auth::id(), 403);

        $application->load(['opportunity.geoRegion', 'documents', 'tasks']);
        $audit = $application->readiness_audit;

        return view('progress-assistant.show', compact('application', 'audit'));
    }
}
