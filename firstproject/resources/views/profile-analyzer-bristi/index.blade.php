@extends('layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8" x-data="{ activeTab: '{{ session('job_match_result') ? 'job_match' : (session('social_audit_result') ? 'social_audit' : 'goal_fit') }}' }">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-200 pb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">AI Profile Analyzer</h1>
            <p class="mt-1 text-slate-600 text-sm">
              
            </p>
        </div>
        @if(session('success'))
            <div class="mt-4 md:mt-0 bg-emerald-50 text-emerald-700 px-4 py-2 rounded-xl text-sm font-medium border border-emerald-200 shadow-sm">
                ✓ {{ session('success') }}
            </div>
        @endif
    </div>

    <!-- Navigation Tabs -->
    <div class="flex flex-wrap items-center gap-3 border-b border-slate-200 pb-1">
        <button 
            @click="activeTab = 'goal_fit'"
            :class="activeTab === 'goal_fit' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
            class="pb-3 border-b-2 text-sm font-semibold transition-colors flex items-center gap-2"
        >
            <span>Step-by-Step Profile Evaluation</span>
        </button>
        <button 
            @click="activeTab = 'job_match'"
            :class="activeTab === 'job_match' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
            class="pb-3 border-b-2 text-sm font-semibold transition-colors flex items-center gap-2"
        >
            <span>Job Description Review & Matcher</span>
        </button>
        <button 
            @click="activeTab = 'social_audit'"
            :class="activeTab === 'social_audit' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
            class="pb-3 border-b-2 text-sm font-semibold transition-colors flex items-center gap-2"
        >
            <span>GitHub & LinkedIn Audit</span>
        </button>
    </div>

    <!-- TAB 1: STEP-BY-STEP CRITERIA EVALUATION -->
    <div x-show="activeTab === 'goal_fit'" class="space-y-8">

        <!-- Overall Score Hero & Summary Badges -->
        <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-2xl p-6 text-white shadow-md flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-widest text-indigo-300">Target Track Readiness</span>
                <h2 class="text-3xl font-black">{{ $analysisResult['overall_score'] }}% Overall Profile Score</h2>
                <p class="text-xs text-slate-300">
                    Direct Profile & CV Analysis for <strong>{{ $profile->career_goal ?? 'Software Engineer' }}</strong> ({{ $targetType }} Track).
                </p>
                <div class="flex flex-wrap gap-2 pt-1">
                    <span class="text-xs bg-emerald-500/20 text-emerald-300 font-bold px-3 py-1 rounded-full border border-emerald-500/30">
                        ✓ {{ $analysisResult['strong_count'] }} Strong Criteria
                    </span>
                    <span class="text-xs bg-amber-500/20 text-amber-300 font-bold px-3 py-1 rounded-full border border-amber-500/30">
                        {{ $analysisResult['moderate_count'] }} Moderate Criteria
                    </span>
                    <span class="text-xs bg-rose-500/20 text-rose-300 font-bold px-3 py-1 rounded-full border border-rose-500/30">
                        {{ $analysisResult['weak_count'] }} Missing / Needs Work
                    </span>
                </div>
            </div>
            <div class="w-24 h-24 rounded-full flex items-center justify-center font-black text-3xl border-4 border-white/20 {{ $analysisResult['overall_score'] >= 75 ? 'bg-emerald-500' : ($analysisResult['overall_score'] >= 50 ? 'bg-amber-500' : 'bg-rose-500') }}">
                {{ $analysisResult['overall_score'] }}%
            </div>
        </div>

        <!-- Step-by-Step Criteria Category List (Clean, Uncluttered Cards) -->
        <div class="space-y-6">
            <h3 class="text-xl font-bold text-slate-900">Step-by-Step Criteria Analysis & Action Plan</h3>

            <div class="space-y-4">
                @foreach($analysisResult['criteria_steps'] as $step)
                    @php
                        $badgeClass = match($step['status']) {
                            'Strong' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'Moderate' => 'bg-amber-100 text-amber-800 border-amber-200',
                            default => 'bg-rose-100 text-rose-800 border-rose-200',
                        };
                    @endphp

                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 hover:border-indigo-300 transition-colors">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-slate-900 text-white font-black text-xs flex items-center justify-center font-mono">
                                    #{{ $step['step_number'] }}
                                </span>
                                <h4 class="text-lg font-bold text-slate-900">{{ $step['category'] }}</h4>
                            </div>
                            <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border {{ $badgeClass }} flex items-center gap-1.5 self-start sm:self-auto">
                                {{ strtoupper($step['status']) }}
                            </span>
                        </div>

                        <div class="text-sm text-slate-700 leading-relaxed space-y-1">
                            <p class="font-semibold text-slate-800">Step Analysis:</p>
                            <p class="text-slate-600 text-xs leading-normal">{{ $step['analysis'] }}</p>
                        </div>

                        <div class="p-3.5 bg-indigo-50/70 border border-indigo-100 rounded-xl text-xs space-y-1">
                            <p class="font-bold text-indigo-900">Step Improvement Action:</p>
                            <p class="text-indigo-800 leading-relaxed">{{ $step['suggestion'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- TAB 2: JOB DESCRIPTION MATCHING & QUALITATIVE REVIEW -->
    <div x-show="activeTab === 'job_match'" class="space-y-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                Paste Job Description for Detailed Match Analysis
            </h3>
            <p class="text-xs text-slate-500">
                Paste any job posting text below. The AI analyzer will extract employer requirements and provide a 2-column breakdown of your strengths vs missing qualifications.
            </p>

            <form action="{{ route('profile-analyzer-bristi.jobMatch') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Target Job Title (Optional):</label>
                    <input type="text" name="job_title" placeholder="e.g. Senior Pharmacist, Full Stack Developer, Data Analyst" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Paste Job Description / Requirements:</label>
                    <textarea name="job_description" rows="5" required placeholder="Paste full job description text here..." class="w-full rounded-xl border border-slate-300 p-4 text-sm focus:ring-2 focus:ring-indigo-600 outline-none"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-3 rounded-xl text-sm shadow-md transition-all flex items-center gap-2">
                        Analyze Job Match Compatibility
                    </button>
                </div>
            </form>
        </div>

        @if(session('job_match_result'))
            @php $res = session('job_match_result'); @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900">Job Match Review: {{ $res['job_title'] }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $res['qualitative_review'] }}</p>
                    </div>
                    <span class="text-2xl font-black px-4 py-2 rounded-2xl {{ $res['match_score'] >= 75 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $res['match_score'] }}% Match
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
                    <div class="bg-emerald-50/80 border border-emerald-200 p-5 rounded-2xl space-y-3">
                        <h4 class="font-bold text-emerald-950 text-sm flex items-center gap-2">
                            ✓ What You Are Good At For This Job
                        </h4>
                        <ul class="space-y-2 text-emerald-900">
                            @foreach($res['strengths'] as $st)
                                <li class="flex items-start gap-2 bg-white p-2.5 rounded-xl border border-emerald-100">
                                    <span class="text-emerald-600 font-bold">▪</span>
                                    <span>{{ $st }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="bg-rose-50/80 border border-rose-200 p-5 rounded-2xl space-y-3">
                        <h4 class="font-bold text-rose-950 text-sm flex items-center gap-2">
                            What The Job Wants That You Lack
                        </h4>
                        <ul class="space-y-2 text-rose-900">
                            @foreach($res['lacking'] as $lk)
                                <li class="flex items-start gap-2 bg-white p-2.5 rounded-xl border border-rose-100">
                                    <span class="text-rose-600 font-bold">▪</span>
                                    <span>{{ $lk }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="p-4 bg-indigo-50 border border-indigo-100 rounded-xl space-y-2 text-xs">
                    <h4 class="font-bold text-indigo-950">Action Items to Tailor ATS Resume:</h4>
                    <ul class="list-disc list-inside space-y-1 text-indigo-900">
                        @foreach($res['tailoring_steps'] as $step)
                            <li>{{ $step }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>

    <!-- TAB 3: GITHUB & LINKEDIN AUDIT -->
    <div x-show="activeTab === 'social_audit'" class="space-y-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                Audit GitHub or LinkedIn Profile Organization
            </h3>

            <form action="{{ route('profile-analyzer-bristi.auditSocial') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Select Platform:</label>
                    <select name="platform" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                        <option value="github">GitHub Profile (Live API)</option>
                        <option value="linkedin">LinkedIn Profile</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Profile URL or Username:</label>
                    <input type="text" name="profile_url" required placeholder="https://github.com/username or username" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                </div>
                <div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl text-sm shadow-md transition-all flex items-center justify-center gap-2">
                        Run Profile Audit
                    </button>
                </div>
            </form>
        </div>

        @if(session('social_audit_result'))
            @php $aud = session('social_audit_result'); @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900">{{ $aud['platform'] }} Profile Audit Result</h3>
                        <p class="text-xs text-slate-500 mt-1">Profile: <a href="{{ $aud['profile_url'] }}" target="_blank" class="text-indigo-600 font-bold underline">{{ $aud['profile_url'] }}</a></p>
                    </div>
                    <span class="text-2xl font-black px-4 py-2 rounded-2xl bg-indigo-50 text-indigo-700 border border-indigo-100">
                        {{ $aud['score'] }} / 100
                    </span>
                </div>

                <div class="space-y-3 text-xs">
                    <h4 class="font-bold text-slate-800 text-sm">Audit Checks:</h4>
                    @foreach($aud['checks'] as $chk)
                        <div class="p-3 rounded-xl border flex items-start gap-3 {{ $chk['status'] ? 'bg-emerald-50/60 border-emerald-200 text-emerald-950' : 'bg-rose-50/60 border-rose-200 text-rose-950' }}">
                            <span class="font-black text-sm">{{ $chk['status'] ? '✓' : '!' }}</span>
                            <div>
                                <p class="font-bold">{{ $chk['title'] }}</p>
                                <p class="text-slate-600 mt-0.5">{{ $chk['detail'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 bg-indigo-50 border border-indigo-100 rounded-xl space-y-2 text-xs">
                    <h4 class="font-bold text-indigo-950">Recommended Profile Optimization Tips:</h4>
                    <ul class="list-disc list-inside space-y-1 text-indigo-900">
                        @foreach($aud['tips'] as $tp)
                            <li>{{ $tp }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
