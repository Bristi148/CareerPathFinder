@extends('layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8" x-data="{ activeTab: '{{ session('job_match_result') ? 'job_match' : (session('social_audit_result') ? 'social_audit' : 'goal_fit') }}' }">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-200 pb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">AI Profile Analyzer</h1>
            <p class="mt-1 text-slate-600 text-sm">
                Detailed step-by-step criteria evaluation, custom job description review, and social profile auditing.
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
            <span>📋</span> Step-by-Step Criteria Evaluation
        </button>
        <button 
            @click="activeTab = 'job_match'"
            :class="activeTab === 'job_match' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
            class="pb-3 border-b-2 text-sm font-semibold transition-colors flex items-center gap-2"
        >
            <span>📄</span> Job Description Review & Matcher
        </button>
        <button 
            @click="activeTab = 'social_audit'"
            :class="activeTab === 'social_audit' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
            class="pb-3 border-b-2 text-sm font-semibold transition-colors flex items-center gap-2"
        >
            <span>🌐</span> GitHub & LinkedIn Audit
        </button>
    </div>

    <!-- TAB 1: STEP-BY-STEP CRITERIA EVALUATION -->
    <div x-show="activeTab === 'goal_fit'" class="space-y-8">

        <!-- Target Selector Form Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <span>🎯</span> Select Your Target Career Track
            </h3>
            <p class="text-xs text-slate-500">
                Choose your current goal (Higher Studies, Job, Internship, Scholarship, etc.) and your target field. The analyzer will systematically evaluate your profile criteria step-by-step.
            </p>

            <form action="{{ route('profile-analyzer-bristi.goalFit') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Target Track Goal:</label>
                    <select name="target_type" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                        @foreach(['Higher Studies', 'Job', 'Internship', 'Scholarship', 'Fellowship', 'Research Opportunity', 'Competition'] as $type)
                            <option value="{{ $type }}" {{ $targetType == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Target Field / Specialty:</label>
                    <input type="text" name="target_field" value="{{ $targetField }}" required placeholder="e.g. Computer Science, ML Engineer, Data Scientist" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                </div>
                <div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl text-sm shadow-md transition-all flex items-center justify-center gap-2">
                        <span>🚀</span> Analyze Profile Step-by-Step
                    </button>
                </div>
            </form>
        </div>

        <!-- Overall Score Hero & Summary Badges -->
        <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-2xl p-6 text-white shadow-md flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-widest text-indigo-300">Target Track Readiness</span>
                <h2 class="text-3xl font-black">{{ $analysisResult['overall_score'] }}% Overall Profile Score</h2>
                <p class="text-xs text-slate-300">
                    Step-by-step evaluation for <strong>{{ $targetType }}</strong> in <strong>{{ $targetField }}</strong>.
                </p>
                <div class="flex flex-wrap gap-2 pt-1">
                    <span class="text-xs bg-emerald-500/20 text-emerald-300 font-bold px-3 py-1 rounded-full border border-emerald-500/30">
                        ✓ {{ $analysisResult['strong_count'] }} Strong Criteria
                    </span>
                    <span class="text-xs bg-amber-500/20 text-amber-300 font-bold px-3 py-1 rounded-full border border-amber-500/30">
                        ⚠️ {{ $analysisResult['moderate_count'] }} Needs Work
                    </span>
                    <span class="text-xs bg-rose-500/20 text-rose-300 font-bold px-3 py-1 rounded-full border border-rose-500/30">
                        ✗ {{ $analysisResult['weak_count'] }} Missing / Weak
                    </span>
                </div>
            </div>
            <div class="w-24 h-24 rounded-full flex items-center justify-center font-black text-3xl border-4 border-white/20 {{ $analysisResult['overall_score'] >= 75 ? 'bg-emerald-500' : ($analysisResult['overall_score'] >= 50 ? 'bg-amber-500' : 'bg-rose-500') }}">
                {{ $analysisResult['overall_score'] }}%
            </div>
        </div>

        <!-- Step-by-Step Criteria Category List -->
        <div class="space-y-6">
            <h3 class="text-xl font-bold text-slate-900">Step-by-Step Criteria Breakdown</h3>

            <div class="space-y-4">
                @foreach($analysisResult['criteria_steps'] as $step)
                    @php
                        $badgeClass = match($step['status']) {
                            'Strong' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'Moderate' => 'bg-amber-100 text-amber-800 border-amber-200',
                            default => 'bg-rose-100 text-rose-800 border-rose-200',
                        };
                        $statusIcon = match($step['status']) {
                            'Strong' => '✓',
                            'Moderate' => '⚠️',
                            default => '✗',
                        };
                    @endphp

                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3 hover:border-indigo-300 transition-colors">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-slate-900 text-white font-black text-xs flex items-center justify-center font-mono">
                                    #{{ $step['step_number'] }}
                                </span>
                                <h4 class="text-lg font-bold text-slate-900">{{ $step['category'] }}</h4>
                            </div>
                            <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border {{ $badgeClass }} flex items-center gap-1.5 self-start sm:self-auto">
                                <span>{{ $statusIcon }}</span> {{ $step['status'] }}
                            </span>
                        </div>

                        <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs flex items-center gap-2 text-slate-700">
                            <span class="font-bold text-slate-500">Current Candidate Data:</span>
                            <span class="font-semibold text-slate-900">{{ $step['candidate_data'] }}</span>
                        </div>

                        <div class="text-xs text-slate-700 leading-relaxed">
                            <p><strong>Step Analysis:</strong> {{ $step['analysis'] }}</p>
                        </div>

                        <div class="p-3.5 bg-indigo-50/70 border border-indigo-100 rounded-xl text-xs space-y-1">
                            <p class="font-bold text-indigo-900">🚀 Step Improvement Action:</p>
                            <p class="text-indigo-800 leading-relaxed">{{ $step['suggestion'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- TAB 2: DETAILED JOB DESCRIPTION REVIEW & MATCHER -->
    <div x-show="activeTab === 'job_match'" class="space-y-8">

        <!-- Input Form -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Detailed Job Description Review & Fit Analysis</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Paste any Job Description text below. The analyzer will perform a qualitative review detailing what you are good at for this job, what the job wants that you currently lack, and how to tailor your CV.
                </p>
            </div>

            <form action="{{ route('profile-analyzer-bristi.jobMatch') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Target Job Title (Optional):</label>
                    <input type="text" name="job_title" placeholder="e.g. Junior Software Engineer at Tech Corp" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Paste Job Description Text:</label>
                    <textarea name="job_description" rows="8" required placeholder="Paste the job requirements, qualifications, and tech stack details here..." class="w-full rounded-xl border border-slate-300 p-4 text-sm focus:ring-2 focus:ring-indigo-600 outline-none"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-slate-900 hover:bg-black text-white font-bold px-6 py-3 rounded-xl text-sm shadow-md transition-all flex items-center gap-2">
                        <span>⚡</span> Run Qualitative Job Review
                    </button>
                </div>
            </form>
        </div>

        @if($jobMatchResult)
            <!-- Detailed Qualitative Review Output Card -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">

                <!-- Title & Fit Score Banner -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">Detailed Job Review</span>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ $jobMatchResult['job_title'] }}</h3>
                    </div>
                    <div class="text-right">
                        <span class="text-3xl font-black {{ $jobMatchResult['match_score'] >= 75 ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $jobMatchResult['match_score'] }}%
                        </span>
                        <p class="text-xs text-slate-400">Job Fit Score</p>
                    </div>
                </div>

                <!-- Executive Qualitative Review -->
                <div class="p-4 bg-indigo-50/70 border border-indigo-100 rounded-xl text-xs font-medium text-indigo-900 leading-relaxed space-y-1">
                    <p class="font-bold text-indigo-950 uppercase tracking-wider">💡 Executive Job Compatibility Rationale:</p>
                    <p class="text-indigo-800">{{ $jobMatchResult['qualitative_review'] }}</p>
                </div>

                <!-- 2-Column Strengths vs Gaps Comparison -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">

                    <!-- What You Are Good At -->
                    <div class="bg-emerald-50/80 p-5 rounded-2xl border border-emerald-200 space-y-3">
                        <h4 class="font-bold text-emerald-950 text-sm flex items-center gap-2">
                            <span>✓</span> What You Are Good At For This Job
                        </h4>
                        <ul class="space-y-2 text-emerald-900">
                            @forelse($jobMatchResult['strengths'] as $str)
                                <li class="flex items-start gap-2 bg-white p-2.5 rounded-xl border border-emerald-100">
                                    <span class="text-emerald-600 font-bold">▪</span>
                                    <span>{{ $str }}</span>
                                </li>
                            @empty
                                <li class="italic text-slate-500">No major direct matches identified yet.</li>
                            @endforelse
                        </ul>
                    </div>

                    <!-- What The Job Is Wanting That You Lack -->
                    <div class="bg-rose-50/80 p-5 rounded-2xl border border-rose-200 space-y-3">
                        <h4 class="font-bold text-rose-950 text-sm flex items-center gap-2">
                            <span>⚠️</span> What The Job Is Wanting That You Currently Lack
                        </h4>
                        <ul class="space-y-2 text-rose-900">
                            @forelse($jobMatchResult['lacking'] as $lack)
                                <li class="flex items-start gap-2 bg-white p-2.5 rounded-xl border border-rose-100">
                                    <span class="text-rose-600 font-bold">▪</span>
                                    <span>{{ $lack }}</span>
                                </li>
                            @empty
                                <li class="italic text-emerald-700 font-medium">None! Your profile covers all key job expectations.</li>
                            @endforelse
                        </ul>
                    </div>

                </div>

                <!-- Extracted Key Tech Stack Categories -->
                @if(!empty($jobMatchResult['job_wants_summary']))
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2 text-xs">
                        <h4 class="font-bold text-slate-800">🛠️ Key Tech Stack Demanded by Job:</h4>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($jobMatchResult['job_wants_summary'] as $cat)
                                <span class="bg-slate-200 text-slate-800 font-semibold px-3 py-1 rounded-full">{{ $cat }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- ATS & Resume Tailoring Action Plan -->
                <div class="p-5 bg-indigo-50 border border-indigo-200 rounded-2xl space-y-3 text-xs">
                    <h4 class="font-bold text-indigo-950 text-sm flex items-center gap-2">
                        <span>📝</span> Recommended CV Tailoring Steps for This Job:
                    </h4>
                    <ul class="space-y-2 text-indigo-900">
                        @foreach($jobMatchResult['tailoring_steps'] as $step)
                            <li class="flex items-start gap-2">
                                <span class="bg-indigo-600 text-white w-4 h-4 rounded-full flex items-center justify-center font-bold text-[10px]">✓</span>
                                <span>{{ $step }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

            </div>
        @endif

    </div>

    <!-- TAB 3: GITHUB & LINKEDIN PROFILE AUDIT -->
    <div x-show="activeTab === 'social_audit'" class="space-y-8">

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">GitHub & LinkedIn Profile Audit</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Enter your GitHub or LinkedIn profile URL to evaluate profile organization, repository documentation, headline clarity, and presentation quality.
                </p>
            </div>

            <form action="{{ route('profile-analyzer-bristi.auditSocial') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Platform:</label>
                    <select name="platform" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                        <option value="github">GitHub Profile</option>
                        <option value="linkedin">LinkedIn Profile</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Profile URL / Username:</label>
                    <input type="text" name="profile_url" required placeholder="e.g. https://github.com/username" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                </div>
                <div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl text-sm shadow-md transition-all flex items-center justify-center gap-2">
                        <span>🌐</span> Run Profile Audit
                    </button>
                </div>
            </form>
        </div>

        @if($socialAuditResult)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded bg-purple-100 text-purple-700">
                            {{ $socialAuditResult['platform'] }} Audit Report
                        </span>
                        <h3 class="text-xl font-bold text-slate-900 mt-2">{{ $socialAuditResult['profile_url'] }}</h3>
                    </div>
                    <div class="text-right">
                        <span class="text-3xl font-black text-purple-600">{{ $socialAuditResult['score'] }}/100</span>
                        <p class="text-xs text-slate-400">Organization Score</p>
                    </div>
                </div>

                <div class="space-y-3 text-xs">
                    <h4 class="font-bold text-slate-900">Audit Criteria Checklist:</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($socialAuditResult['checks'] as $chk)
                            <div class="p-3 rounded-xl border {{ $chk['status'] ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200' }}">
                                <p class="font-bold {{ $chk['status'] ? 'text-emerald-900' : 'text-amber-900' }}">
                                    {{ $chk['status'] ? '✓' : '⚠️' }} {{ $chk['title'] }}
                                </p>
                                <p class="text-[11px] mt-0.5 {{ $chk['status'] ? 'text-emerald-700' : 'text-amber-800' }}">
                                    {{ $chk['detail'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="p-4 bg-purple-50 border border-purple-100 rounded-xl text-xs space-y-2">
                    <h4 class="font-bold text-purple-900">🚀 Optimization Tips to Improve Score:</h4>
                    <ul class="list-disc ml-4 text-purple-800 space-y-1">
                        @foreach($socialAuditResult['tips'] as $tip)
                            <li>{{ $tip }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

    </div>

</div>
@endsection
