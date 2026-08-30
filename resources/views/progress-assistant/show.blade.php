@extends('layout')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <a href="{{ route('progress-assistant.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 mb-2">
                &larr; Back to Progress Assistant Overview
            </a>
            <h1 class="text-2xl font-black text-slate-900 flex items-center gap-3">
                Pre-Submission Readiness Audit
            </h1>
            <p class="text-sm text-slate-600 mt-1">
                Auditing: <span class="font-bold text-slate-800">{{ $application->opportunity->title }}</span>
            </p>
        </div>
        <div class="text-right">
            <div class="text-3xl font-black {{ $audit['percentage'] === 100 ? 'text-emerald-600' : ($audit['percentage'] >= 50 ? 'text-indigo-600' : 'text-amber-600') }}">
                {{ $audit['percentage'] }}%
            </div>
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ $audit['percentage'] === 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                {{ $audit['status'] }}
            </span>
        </div>
    </div>

    <!-- Readiness Bar -->
    <div class="w-full bg-slate-200 h-3 rounded-full overflow-hidden mb-8 shadow-inner">
        <div class="h-full rounded-full transition-all duration-500 {{ $audit['percentage'] === 100 ? 'bg-emerald-500' : ($audit['percentage'] >= 50 ? 'bg-indigo-500' : 'bg-amber-500') }}"
             style="width: {{ $audit['percentage'] }}%"></div>
    </div>

    <div class="space-y-6">
        <!-- 1. Core Document Requirements Checklist -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                📄 1. Required Documents Checklist (Weight: 50%)
            </h2>

            <div class="space-y-3">
                @foreach(['Resume / CV', 'Statement of Purpose (SOP)', 'Recommendation Letter (LOR)', 'Academic Transcript'] as $docType)
                    @php
                        $isAttached = in_array($docType, $audit['attached_docs']);
                    @endphp
                    <div class="flex items-center justify-between p-3.5 rounded-2xl border {{ $isAttached ? 'bg-emerald-50/50 border-emerald-200 text-emerald-900' : 'bg-rose-50/50 border-rose-200 text-rose-900' }}">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold {{ $isAttached ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }}">
                                {{ $isAttached ? '✓' : '✕' }}
                            </span>
                            <span class="text-sm font-bold">{{ $docType }}</span>
                        </div>
                        <div>
                            @if($isAttached)
                                <span class="text-xs font-semibold text-emerald-700">Uploaded in Vault</span>
                            @else
                                <a href="{{ route('documents.index', ['application_id' => $application->id]) }}" class="px-3 py-1.5 bg-rose-600 text-white text-xs font-bold rounded-xl hover:bg-rose-700 transition shadow-2xs">
                                    + Upload to Vault
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 2. Submission Status Checklist -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                🚀 2. Application Submission Status (Weight: 25%)
            </h2>

            <div class="flex items-center justify-between p-4 rounded-2xl border {{ $application->submitted_date ? 'bg-emerald-50/50 border-emerald-200' : 'bg-amber-50/50 border-amber-200' }}">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">
                        {{ $application->submitted_date ? 'Application Recorded as Submitted' : 'Application Not Yet Submitted' }}
                    </h3>
                    <p class="text-xs text-slate-600 mt-0.5">
                        {{ $application->submitted_date ? 'Submitted on: ' . $application->submitted_date->format('M d, Y') : 'Current stage: ' . $application->status }}
                    </p>
                </div>
                <div>
                    @if(!$application->submitted_date)
                        <form method="POST" action="{{ route('applications.updateStatus', $application) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="Applied">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition">
                                Mark as Submitted
                            </button>
                        </form>
                    @else
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-xl">
                            ✓ Submitted
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- 3. Buffer Tasks Checklist -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                ⏳ 3. Back-Scheduled Preparation Milestones (Weight: 25%)
            </h2>

            <div class="space-y-2">
                @forelse($application->tasks as $task)
                    <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-3">
                            <form method="POST" action="{{ route('deadline-planner.toggleTask', $task) }}">
                                @csrf
                                @method('PATCH')
                                <input type="checkbox" onchange="this.form.submit()" {{ $task->completed ? 'checked' : '' }}
                                       class="w-4 h-4 text-emerald-600 rounded-sm focus:ring-emerald-500 cursor-pointer">
                            </form>
                            <span class="text-xs font-semibold {{ $task->completed ? 'line-through text-slate-400' : 'text-slate-800' }}">
                                {{ $task->description }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="text-slate-500">{{ $task->due_date?->format('M d') ?? 'No date' }}</span>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $task->badge_class }}">
                                {{ ucfirst(str_replace('_', ' ', $task->urgency_status)) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No buffer tasks created yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
