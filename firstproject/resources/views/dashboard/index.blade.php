@extends('layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">

    <!-- Welcome Hero Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-8 text-white shadow-lg space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-indigo-300 text-xs font-bold uppercase tracking-widest mb-1">Student Career Portal</p>
                <h1 class="text-3xl font-extrabold tracking-tight">Welcome back, {{ auth()->user()->name }}</h1>
                <p class="text-slate-300 text-xs mt-1"></p>
            </div>
            <a href="{{ route('profile.edit') }}"
               class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 text-white text-sm font-semibold px-5 py-2.5 rounded-xl border border-white/20 transition-all backdrop-blur-sm shadow-sm">
                <span>Edit Profile Information</span>
            </a>
        </div>

        <!-- Profile Completion Progress Bar -->
        <div class="bg-white/10 border border-white/15 rounded-2xl p-4 space-y-2">
            <div class="flex items-center justify-between text-xs font-semibold">
                <span class="text-slate-200">Profile Completion Index</span>
                <span class="text-indigo-300 font-mono text-sm">{{ $profile->completion_percent }}%</span>
            </div>
            <div class="w-full bg-white/20 rounded-full h-3 overflow-hidden">
                <div class="h-3 bg-gradient-to-r from-indigo-400 to-emerald-400 rounded-full transition-all duration-700" style="width: {{ $profile->completion_percent }}%"></div>
            </div>
        </div>
    </div>

    <!-- Quick Metrics Row -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

        <!-- Max GPA Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Highest Cumulative GPA</p>
                <h3 class="text-3xl font-black text-slate-900 mt-1">
                    {{ number_format($profile->educations ? $profile->educations->max('gpa') : 0, 2) }}
                </h3>
                <p class="text-xs text-slate-400 mt-1">{{ $profile->educations ? $profile->educations->count() : 0 }} Education entry(ies)</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs uppercase">
                GPA
            </div>
        </div>

        <!-- Total Skills Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Skills Logged</p>
                <h3 class="text-3xl font-black text-slate-900 mt-1">
                    {{ $profile->skills ? $profile->skills->count() : 0 }}
                </h3>
                <p class="text-xs text-slate-400 mt-1">Technical & core competencies</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-xs uppercase">
                Skills
            </div>
        </div>

        <!-- Work Experience Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Work / Internships</p>
                <h3 class="text-3xl font-black text-slate-900 mt-1">
                    {{ $profile->workExperiences ? $profile->workExperiences->count() : 0 }}
                </h3>
                <p class="text-xs text-slate-400 mt-1">Industry experiences logged</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs uppercase">
                Exp
            </div>
        </div>

    </div>

    <!-- Future Plan & Target Goal Banner -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                Target Career Goal & Languages
            </h2>
            <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Update Goal &rarr;</a>
        </div>
        @if($profile->career_goal)
            <div class="p-4 bg-indigo-50/50 border border-indigo-100 rounded-xl space-y-1">
                <p class="text-xs font-bold text-indigo-900 uppercase tracking-wider">Career Objective</p>
                <p class="text-base font-semibold text-slate-900">{{ $profile->career_goal }}</p>
                @if($profile->language_proficiency)
                    <p class="text-xs text-slate-500 mt-1">Languages: <span class="font-medium text-slate-700">{{ $profile->language_proficiency }}</span></p>
                @endif
            </div>
        @else
            <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800 flex items-center justify-between">
                <span>Your career goal is not set yet. Adding a goal enables customized AI roadmap generation!</span>
                <a href="{{ route('profile.edit') }}" class="font-bold underline text-amber-900">Set Goal Now</a>
            </div>
        @endif
    </div>

    <!-- Education & Work Experience Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Education Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    Education Overview
                </h2>
                <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-indigo-600 hover:underline">+ Add Entry</a>
            </div>

            <div class="space-y-3">
                @forelse($profile->educations as $edu)
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between">
                        <div class="space-y-0.5">
                            <h4 class="font-bold text-slate-900 text-sm">{{ $edu->institution }}</h4>
                            <p class="text-xs text-slate-600">{{ $edu->degree ?: 'No degree specified' }}</p>
                        </div>
                        @if($edu->gpa)
                            <span class="text-xs font-extrabold bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
                                GPA {{ number_format($edu->gpa, 2) }}
                            </span>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic py-4 text-center">No education added yet. <a href="{{ route('profile.edit') }}" class="text-indigo-600 underline">Add education</a></p>
                @endforelse
            </div>
        </div>

        <!-- Work Experience Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    Work & Internship History
                </h2>
                <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-indigo-600 hover:underline">+ Add Entry</a>
            </div>

            <div class="space-y-3">
                @forelse($profile->workExperiences as $we)
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <h4 class="font-bold text-slate-900 text-sm">{{ $we->role ?: 'Role Not Specified' }}</h4>
                        <p class="text-xs text-slate-600 font-medium">{{ $we->company }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic py-4 text-center">No work experience logged yet. <a href="{{ route('profile.edit') }}" class="text-indigo-600 underline">Add experience</a></p>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Skills Matrix -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <span>⚡</span> Technical Skills Matrix
            </h2>
            <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-indigo-600 hover:underline">+ Manage Skills</a>
        </div>

        <div class="flex flex-wrap gap-2">
            @forelse($profile->skills as $skill)
                <span class="text-xs bg-indigo-50 text-indigo-900 font-semibold px-3 py-1.5 rounded-full border border-indigo-100 flex items-center gap-1.5">
                    {{ $skill->name }}
                    <span class="text-[10px] bg-white text-indigo-600 px-1.5 py-0.5 rounded-full font-mono border border-indigo-100">
                        {{ $skill->level ?: 'Intermediate' }}
                    </span>
                </span>
            @empty
                <p class="text-xs text-slate-400 italic py-2">No skills added yet.</p>
            @endforelse
        </div>
    </div>

    <!-- AI Feature Launchers Section -->
    <div class="space-y-4">
        <h2 class="text-xl font-extrabold text-slate-900">Career Pathfinder AI Features</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            <!-- AI CV Builder -->
            <a href="{{ route('cv-builder.show') }}" class="group bg-white border border-slate-200 hover:border-indigo-500 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </span>
                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">Ready</span>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">AI CV Builder & Parser</h3>
                </div>
                <div class="text-[11px] font-bold text-indigo-600 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                    <span>Launch</span> &rarr;
                </div>
            </a>

            <!-- AI Profile Analyzer -->
            <a href="{{ route('profile-analyzer-bristi.show') }}" class="group bg-white border border-slate-200 hover:border-indigo-500 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="p-2.5 bg-blue-50 text-blue-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </span>
                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Active</span>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">AI Profile Analyzer</h3>
                </div>
                <div class="text-[11px] font-bold text-indigo-600 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                    <span>Analyze</span> &rarr;
                </div>
            </a>

            <!-- Career Roadmap Generator -->
            <a href="{{ route('roadmap-bristi.show') }}" class="group bg-white border border-slate-200 hover:border-indigo-500 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="p-2.5 bg-purple-50 text-purple-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    </span>
                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Active</span>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">Career Roadmap Generator</h3>
                </div>
                <div class="text-[11px] font-bold text-indigo-600 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                    <span>View Roadmap</span> &rarr;
                </div>
            </a>

            <!-- AI Interviewer Chatbot -->
            <a href="{{ route('interview-bristi.index') }}" class="group bg-white border border-slate-200 hover:border-indigo-500 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="p-2.5 bg-rose-50 text-rose-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 016 0v6a3 3 0 01-3 3z"/></svg>
                    </span>
                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">New AI</span>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">AI Interviewer Chatbot</h3>
                </div>
                <div class="text-[11px] font-bold text-indigo-600 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                    <span>Start Practice</span> &rarr;
                </div>
            </a>

        </div>
    </div>

</div>
@endsection
