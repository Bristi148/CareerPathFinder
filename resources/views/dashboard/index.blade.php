@extends('layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Welcome Hero -->
    <div class="rounded-3xl bg-linear-to-r from-indigo-900 via-indigo-800 to-purple-900 p-8 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold text-indigo-200 border border-white/10">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Student Career Pipeline & Portfolio Suite
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                    Welcome back, {{ auth()->user()->name }}! 👋
                </h1>
                <p class="text-sm text-indigo-100/90 leading-relaxed">
                    Track your scholarship applications, organize opportunities into personal folders, draft SOPs in the Document Vault, and plan preparation buffers ahead of deadlines.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('opportunities.index') }}" class="px-5 py-2.5 rounded-2xl bg-white text-indigo-900 font-bold text-sm shadow-md hover:bg-indigo-50 transition transform active:scale-95">
                    Explore Opportunities
                </a>
                <a href="{{ route('applications.tracker') }}" class="px-5 py-2.5 rounded-2xl bg-indigo-700/60 hover:bg-indigo-700 text-white font-bold text-sm border border-white/20 transition">
                    Kanban Tracker
                </a>
            </div>
        </div>
    </div>

    <!-- Feature Quick Launchpad (6 Module Cards) -->
    <div>
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 flex items-center gap-2">
            🚀 Core Application Features
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <!-- Feature 11: Bookmark & Collections -->
            <a href="{{ route('bookmarks.index') }}" class="group block p-6 bg-white rounded-3xl border border-slate-200 shadow-xs hover:shadow-xl hover:border-indigo-300 transition duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 group-hover:bg-indigo-600 text-indigo-600 group-hover:text-white flex items-center justify-center transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                    </div>
                    <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">Feature 11</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 group-hover:text-indigo-600 transition">Bookmark & Collections</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Save opportunities into named personal folders and organize by priority and deadline.</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-600">
                    <span>{{ auth()->user()->collections->count() }} Folders</span>
                    <span class="text-indigo-600 group-hover:translate-x-1 transition">&rarr;</span>
                </div>
            </a>

            <!-- Feature 12: Application Tracker -->
            <a href="{{ route('applications.tracker') }}" class="group block p-6 bg-white rounded-3xl border border-slate-200 shadow-xs hover:shadow-xl hover:border-indigo-300 transition duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 group-hover:bg-purple-600 text-purple-600 group-hover:text-white flex items-center justify-center transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <span class="text-xs font-bold text-purple-600 bg-purple-50 px-2.5 py-1 rounded-full">Feature 12</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 group-hover:text-purple-600 transition">Application Tracker</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Kanban pipeline tracking applications across Interested, Applied, Review, Interview, and Awarded.</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-600">
                    <span>{{ auth()->user()->applications->count() }} In Pipeline</span>
                    <span class="text-purple-600 group-hover:translate-x-1 transition">&rarr;</span>
                </div>
            </a>

            <!-- Feature 13: Document Vault -->
            <a href="{{ route('documents.index') }}" class="group block p-6 bg-white rounded-3xl border border-slate-200 shadow-xs hover:shadow-xl hover:border-indigo-300 transition duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 group-hover:bg-blue-600 text-blue-600 group-hover:text-white flex items-center justify-center transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full">Feature 13</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-600 transition">Document Vault</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Store resumes, SOP essays, recommendation letters, and transcripts with version history tracking.</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-600">
                    <span>Multi-Version Storage</span>
                    <span class="text-blue-600 group-hover:translate-x-1 transition">&rarr;</span>
                </div>
            </a>

            <!-- Feature 14: Application Progress Assistant -->
            <a href="{{ route('progress-assistant.index') }}" class="group block p-6 bg-white rounded-3xl border border-slate-200 shadow-xs hover:shadow-xl hover:border-indigo-300 transition duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white flex items-center justify-center transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">Feature 14</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 group-hover:text-emerald-600 transition">Progress Assistant</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Pre-submission readiness audit checking missing documents, fields, and readiness percentage.</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-600">
                    <span>Readiness Audit (0-100%)</span>
                    <span class="text-emerald-600 group-hover:translate-x-1 transition">&rarr;</span>
                </div>
            </a>

            <!-- Feature 15: Deadline Buffer Planner -->
            <a href="{{ route('deadline-planner.index') }}" class="group block p-6 bg-white rounded-3xl border border-slate-200 shadow-xs hover:shadow-xl hover:border-indigo-300 transition duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 group-hover:bg-amber-600 text-amber-600 group-hover:text-white flex items-center justify-center transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full">Feature 15</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 group-hover:text-amber-600 transition">Deadline Buffer Planner</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Auto-back-schedules milestones (T-28d SOP, T-21d LOR, T-14d transcript) with buffer safety margins.</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-600">
                    <span>Back-Scheduling Engine</span>
                    <span class="text-amber-600 group-hover:translate-x-1 transition">&rarr;</span>
                </div>
            </a>

            <!-- AI CV Builder & Collaborator Modules -->
            <a href="{{ route('cv-builder.show') }}" class="group block p-6 bg-white rounded-3xl border border-slate-200 shadow-xs hover:shadow-xl hover:border-indigo-300 transition duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 group-hover:bg-rose-600 text-rose-600 group-hover:text-white flex items-center justify-center transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2.5 py-1 rounded-full">AI Module</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 group-hover:text-rose-600 transition">AI CV Builder & Roadmap</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Interactive CV generation assistant, career roadmap steps, and profile analyzer.</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-600">
                    <span>Profile & AI Tools</span>
                    <span class="text-rose-600 group-hover:translate-x-1 transition">&rarr;</span>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
