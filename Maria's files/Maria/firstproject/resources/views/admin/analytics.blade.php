@extends('layout')
@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Admin: Analytics & Reporting</h1>
    <p class="text-slate-500 text-sm mt-0.5">Track user activity, application volumes, success rates, and popular metrics.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Users</span>
        <p class="text-3xl font-extrabold text-slate-800 mt-2">{{ $totalUsers }}</p>
        <span class="text-xs text-slate-500 mt-1 block">Active applicant profiles</span>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Applications</span>
        <p class="text-3xl font-extrabold text-slate-800 mt-2">{{ $totalApplications }}</p>
        <span class="text-xs text-slate-500 mt-1 block">Tracked across all categories</span>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Application Success Rate</span>
        <p class="text-3xl font-extrabold text-indigo-600 mt-2">{{ $successRate }}%</p>
        <span class="text-xs text-slate-500 mt-1 block">Awarded / Total ratio</span>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Avg Profile Completion</span>
        <p class="text-3xl font-extrabold text-indigo-600 mt-2">{{ $avgCompletionPercent }}%</p>
        <span class="text-xs text-slate-500 mt-1 block">Average of all user profiles</span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Popular Opportunities -->
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm h-fit">
        <h2 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
            Most Popular Opportunities
        </h2>
        
        <div class="space-y-4">
            @forelse($popularOpportunities as $opp)
                <div class="flex items-center justify-between p-4 border border-slate-100 bg-slate-50/50 rounded-xl">
                    <div>
                        <p class="font-semibold text-sm text-slate-800">{{ $opp->title }}</p>
                        <span class="text-xs text-slate-400 font-medium">{{ $opp->type }} &middot; {{ $opp->country }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-bold text-indigo-600">{{ $opp->applications_count }}</span>
                        <span class="text-xs text-slate-400 block font-medium">applications</span>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-400 italic text-center py-6">No applications tracked yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Historical Metric Logs -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Historical Metrics Log
        </h2>

        <div class="space-y-3.5">
            @forelse($historicalReports as $report)
                <div class="border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                    <div class="flex justify-between items-start">
                        <span class="text-sm font-semibold text-slate-700 capitalize">
                            {{ str_replace('_', ' ', $report->metric_name) }}
                        </span>
                        <span class="text-sm font-bold text-slate-800">
                            {{ $report->value }}
                        </span>
                    </div>
                    <span class="text-[10px] text-slate-400 font-medium">
                        Period: {{ $report->period_start ? \Carbon\Carbon::parse($report->period_start)->format('M d') : 'N/A' }} - {{ $report->period_end ? \Carbon\Carbon::parse($report->period_end)->format('M d, Y') : 'N/A' }}
                    </span>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic text-center py-4">No historical report logs found.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection
