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

    <!-- Section 2: Core Application Features (Nusrat) -->
    <div class="space-y-4 pt-6 border-t border-slate-200/60">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-extrabold text-slate-900 flex items-center gap-2">
                <span>🚀 Core Application Features</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <!-- 1. Bookmark & Collections -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                        </div>
                        <span class="bg-purple-50 text-purple-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 11</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Bookmark & Collections</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">Save opportunities into named personal folders and organize by priority and deadline.</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Manage Folders</span>
                    <a href="{{ route('bookmarks.index') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">Manage Folders &rarr;</a>
                </div>
            </div>

            <!-- 2. Application Tracker -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <span class="bg-purple-50 text-purple-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 12</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Application Tracker</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">Kanban pipeline tracking applications across Interested, Applied, Review, Interview, and Awarded.</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Kanban Pipeline</span>
                    <a href="{{ route('applications.tracker') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">Kanban Board &rarr;</a>
                </div>
            </div>

            <!-- 3. Document Vault -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/></svg>
                        </div>
                        <span class="bg-purple-50 text-purple-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 13</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Document Vault</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">Store resumes, SOP essays, recommendation letters, and transcripts with version history tracking.</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Multi-Version Storage</span>
                    <a href="{{ route('documents.index') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">Open Vault &rarr;</a>
                </div>
            </div>

            <!-- 4. Progress Assistant -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 14</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Progress Assistant</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">Pre-submission readiness audit checking missing documents, fields, and readiness percentage.</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Readiness Audit</span>
                    <a href="{{ route('progress-assistant.index') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">Audit Readiness &rarr;</a>
                </div>
            </div>

            <!-- 5. Deadline Buffer Planner -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="bg-amber-50 text-amber-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 15</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Deadline Buffer Planner</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">Auto-back-schedules milestones (T-28d SOP, T-21d LOR, T-14d transcript) with buffer safety margins.</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Back-Scheduling Engine</span>
                    <a href="{{ route('deadline-planner.index') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">Buffer Planner &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 3: Discovery & Eligibility Tools (Mahadiat) -->
    <div class="space-y-4 pt-6 border-t border-slate-200/60">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-extrabold text-slate-900 flex items-center gap-2">
                <span>🌐 Discovery & Eligibility Tools</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- 1. Eligibility Audit Engine -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 6</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Eligibility Checker</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">Cross-references academic GPA, field of study, and degree level against opportunity requirements.</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Rules Engine</span>
                    <a href="{{ route('eligibility-mahadiat.check') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">Check Eligibility &rarr;</a>
                </div>
            </div>

            <!-- 2. Interactive Geo Explorer Map -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V11a2 2 0 012-2h1.055M11 20.055V18a2 2 0 012-2h2a2 2 0 002-2v-1a2 2 0 012-2h2.945M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 7</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Interactive Geo Map</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">Map visualization displaying available opportunities grouped by global regions and countries.</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Region Map</span>
                    <a href="{{ route('geo-map-mahadiat.index') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">Open Geo Map &rarr;</a>
                </div>
            </div>

            <!-- 3. Smart Opportunity Discovery -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <span class="bg-purple-50 text-purple-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 8</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Opportunity Discovery</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">Explore global scholarships, grants, and internships with funding badges and filter details.</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Listings Directory</span>
                    <a href="{{ route('opportunities-mahadiat.index') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">Browse Listings &rarr;</a>
                </div>
            </div>

            <!-- 4. Multi-Filter Search & Recommendations -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <span class="bg-amber-50 text-amber-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 9 & 10</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Search & Recommendations</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">Multi-criteria filtering by region, category, and minimum GPA with AI score matching.</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Smart Search</span>
                    <a href="{{ route('search-mahadiat.index') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">Search & Match &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 4: Opportunity Intelligence & Admin Tools (Maria) -->
    <div class="space-y-4 pt-6 border-t border-slate-200/60">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-extrabold text-slate-900 flex items-center gap-2">
                <span>📊 Opportunity Intelligence & Notifications</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- 1. Crowdsourced Intelligence & Success Stories (Feature 17 & 20) -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 17 & 20</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Intelligence & Stories</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">View crowdsourced acceptance rates, GPA averages, essay prompts, and published success stories.</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Crowdsourced Reports</span>
                    <a href="{{ route('opportunities.index') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">Explore Listings &rarr;</a>
                </div>
            </div>

            <!-- 2. Notification Center (Feature 18) -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        </div>
                        <span class="bg-amber-50 text-amber-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 18</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Notification Center</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">In-app alerts and simulated email notifications triggered by application status updates.</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Alert Channel</span>
                    <a href="{{ route('notifications.index') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">View Alerts &rarr;</a>
                </div>
            </div>

            <!-- 3. Admin Opportunity Management (Feature 16) -->
            @if(auth()->user()->isAdmin())
                <div class="bg-white border border-indigo-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <span class="bg-indigo-100 text-indigo-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 16 (Admin)</span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-1">Admin Panel</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4">CRUD portal to create, edit, publish, or remove opportunity listings.</p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                        <span>Listings Management</span>
                        <a href="{{ route('admin.opportunities.index') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">Manage Panel &rarr;</a>
                    </div>
                </div>

                <!-- 4. Admin System Analytics (Feature 19) -->
                <div class="bg-white border border-indigo-200 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <span class="bg-indigo-100 text-indigo-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Feature 19 (Admin)</span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-1">System Analytics</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4">Dashboard reporting user growth, application counts, and top bookmarked opportunities.</p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                        <span>Metrics Report</span>
                        <a href="{{ route('admin.analytics') }}" class="text-indigo-600 hover:text-indigo-800 transition font-bold">View Analytics &rarr;</a>
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
