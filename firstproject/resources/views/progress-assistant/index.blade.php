@extends('layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                <span class="p-2.5 bg-emerald-600 text-white rounded-xl shadow-md">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </span>
                Application Progress Assistant
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Pre-submission audit & completion checklist — inspect missing documents and buffer tasks before submitting.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('applications.tracker') }}" class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50 transition shadow-xs">
                &larr; Return to Kanban Tracker
            </a>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Ready to Submit (100%)</div>
            <div class="mt-2 text-3xl font-bold text-emerald-600">{{ $readyCount }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">In Progress (40% - 99%)</div>
            <div class="mt-2 text-3xl font-bold text-indigo-600">{{ $inProgressCount }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-rose-600 uppercase tracking-wider">Action Required (< 40%)</div>
            <div class="mt-2 text-3xl font-bold text-rose-600">{{ $actionRequiredCount }}</div>
        </div>
    </div>

    <!-- Application Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($applications as $app)
            @php
                $audit = $app->readiness_audit;
            @endphp
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                            {{ $app->opportunity->type }}
                        </span>
                        <h2 class="text-lg font-bold text-slate-900 mt-2">{{ $app->opportunity->title }}</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Stage: <span class="font-bold text-slate-700">{{ $app->status }}</span></p>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-black {{ $audit['percentage'] === 100 ? 'text-emerald-600' : ($audit['percentage'] >= 50 ? 'text-indigo-600' : 'text-amber-600') }}">
                            {{ $audit['percentage'] }}%
                        </div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $audit['percentage'] === 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                            {{ $audit['status'] }}
                        </span>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500 {{ $audit['percentage'] === 100 ? 'bg-emerald-500' : ($audit['percentage'] >= 50 ? 'bg-indigo-500' : 'bg-amber-500') }}"
                         style="width: {{ $audit['percentage'] }}%"></div>
                </div>

                <!-- Checklist Preview -->
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <div class="font-bold text-slate-700 mb-1 flex items-center gap-1 text-emerald-600">
                            ✓ Attached ({{ count($audit['attached_docs']) }})
                        </div>
                        <ul class="text-[11px] text-slate-600 space-y-0.5">
                            @forelse($audit['attached_docs'] as $att)
                                <li>&bull; {{ $att }}</li>
                            @empty
                                <li class="text-slate-400">None yet</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <div class="font-bold text-slate-700 mb-1 flex items-center gap-1 text-rose-600">
                            ✕ Missing ({{ count($audit['missing_docs']) }})
                        </div>
                        <ul class="text-[11px] text-slate-600 space-y-0.5">
                            @forelse($audit['missing_docs'] as $mis)
                                <li>&bull; {{ $mis }}</li>
                            @empty
                                <li class="text-emerald-600 font-semibold">All core docs uploaded!</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                    <span class="text-xs text-slate-500">
                        Tasks: <strong class="text-slate-800">{{ $audit['completed_tasks'] }}/{{ $audit['total_tasks'] }}</strong> completed
                    </span>
                    <a href="{{ route('progress-assistant.show', $app) }}" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition">
                        View Full Audit & Checklist &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-2 text-center py-16 bg-white rounded-3xl border border-slate-200">
                <p class="text-slate-500 text-sm">No applications in pipeline to audit yet.</p>
                <a href="{{ route('bookmarks.index') }}" class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl">
                    Browse Bookmarks
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection
