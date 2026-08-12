@extends('layout')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-200 pb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Adaptive Career Roadmap Generator</h1>
            <p class="mt-1 text-slate-600 text-sm">
                Personalized 6-phase career action plan with direct YouTube video course recommendations.
            </p>
        </div>
        @if(session('success'))
            <div class="mt-4 md:mt-0 bg-emerald-50 text-emerald-700 px-4 py-2 rounded-xl text-sm font-medium border border-emerald-200 shadow-sm">
                ✓ {{ session('success') }}
            </div>
        @endif
    </div>

    <!-- Adaptive Career Goal & Preference Input Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <span>🎯</span> Generate Your Adaptive Career Plan
            </h3>
            <span class="text-xs text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full font-semibold">Personalized AI Setup</span>
        </div>
        <p class="text-xs text-slate-500">
            Tell us your target goal and preferences. The system will analyze your CV, existing skills, and AI Profile Analyzer gaps to build a custom roadmap with curated YouTube learning resources.
        </p>

        <form action="{{ route('roadmap-bristi.generate') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Target Career Goal:</label>
                    <input 
                        type="text" 
                        name="career_goal" 
                        value="{{ old('career_goal', $profile->career_goal ?? 'Software Engineer') }}"
                        placeholder="e.g. Software Engineer, Data Scientist, ML Engineer"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 outline-none"
                        required
                    />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Target Position / Track:</label>
                    <select name="target_position" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                        @foreach(['Internship', 'Job', 'Higher Studies', 'Research Opportunity', 'Scholarship', 'Competition'] as $pos)
                            <option value="{{ $pos }}" {{ old('target_position', $targetPosition ?? '') == $pos ? 'selected' : '' }}>{{ $pos }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Current Skill Level:</label>
                    <select name="skill_level" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                        <option value="Beginner" {{ old('skill_level', $skillLevel ?? '') == 'Beginner' ? 'selected' : '' }}>Beginner (Starting fresh)</option>
                        <option value="Intermediate" {{ old('skill_level', $skillLevel ?? '') == 'Intermediate' ? 'selected' : '' }}>Intermediate (Some concepts known)</option>
                        <option value="Advanced" {{ old('skill_level', $skillLevel ?? '') == 'Advanced' ? 'selected' : '' }}>Advanced (Refining specialized stack)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Available Time Per Week:</label>
                    <select name="weekly_hours" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                        <option value="5-10 hrs/week" {{ old('weekly_hours', $weeklyHours ?? '') == '5-10 hrs/week' ? 'selected' : '' }}>5-10 hrs/week (Part-Time)</option>
                        <option value="10-20 hrs/week" {{ old('weekly_hours', $weeklyHours ?? '') == '10-20 hrs/week' ? 'selected' : '' }}>10-20 hrs/week (Regular Study)</option>
                        <option value="20+ hrs/week" {{ old('weekly_hours', $weeklyHours ?? '') == '20+ hrs/week' ? 'selected' : '' }}>20+ hrs/week (Intensive Bootcamp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Target Deadline / Timeframe:</label>
                    <select name="target_deadline" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                        <option value="1 Month" {{ old('target_deadline', $targetDeadline ?? '') == '1 Month' ? 'selected' : '' }}>1 Month (Fast Track)</option>
                        <option value="3 Months" {{ old('target_deadline', $targetDeadline ?? '') == '3 Months' ? 'selected' : '' }}>3 Months (Standard Quarter)</option>
                        <option value="6 Months" {{ old('target_deadline', $targetDeadline ?? '') == '6 Months' ? 'selected' : '' }}>6 Months (Semester Goal)</option>
                        <option value="1 Year" {{ old('target_deadline', $targetDeadline ?? '') == '1 Year' ? 'selected' : '' }}>1 Year (Long Term)</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button 
                        type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl text-sm shadow-md transition-all flex items-center justify-center gap-2"
                    >
                        <span>🚀</span> Generate Adaptive Plan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Progress & Re-Assessment Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-2xl p-6 text-white shadow-md flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2">
            <span class="text-xs font-bold uppercase tracking-widest text-indigo-300">Adaptive Progress Tracker</span>
            <h3 class="text-2xl font-black">{{ $completedSteps }} of {{ $totalSteps }} Milestones Completed</h3>
            <p class="text-xs text-slate-300">
                Current Career Goal: <strong>{{ $profile->career_goal ?? 'Not Set' }}</strong> | Commitment: <strong>{{ $weeklyHours }}</strong> | Target: <strong>{{ $targetDeadline }}</strong>
            </p>
            <div class="w-full md:w-80 bg-white/20 rounded-full h-3 overflow-hidden mt-2">
                <div class="bg-gradient-to-r from-indigo-400 to-emerald-400 h-3 rounded-full transition-all duration-700" style="width: {{ $progressPercent }}%"></div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-3">
            <span class="text-3xl font-black text-indigo-400 font-mono">{{ $progressPercent }}%</span>
            <form action="{{ route('roadmap-bristi.reassess') }}" method="POST">
                @csrf
                <button type="submit" class="bg-white/15 hover:bg-white/25 text-white font-bold px-4 py-2.5 rounded-xl text-xs border border-white/20 shadow transition-all flex items-center gap-2">
                    <span>🔄</span> Re-Assess Roadmap
                </button>
            </form>
        </div>
    </div>

    <!-- 6-PHASE ADAPTIVE MILESTONE TIMELINE -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
        <h3 class="text-xl font-bold text-slate-900 border-b border-slate-100 pb-4">
            Adaptive 6-Phase Career Execution Journey
        </h3>

        @if($steps->isEmpty())
            <div class="text-center py-12 space-y-3">
                <div class="text-4xl">🗺️</div>
                <h4 class="text-base font-semibold text-slate-800">No Roadmap Steps Generated Yet</h4>
                <p class="text-slate-500 text-xs max-w-md mx-auto">
                    Fill out your career goal and preferences above and click "Generate Adaptive Plan" to build your personalized 6-phase journey.
                </p>
            </div>
        @else
            <div class="space-y-8">
                @php
                    $groupedPhases = $steps->groupBy('phase');
                @endphp

                @foreach($groupedPhases as $phaseName => $phaseSteps)
                    <div class="space-y-4">
                        <!-- Phase Header -->
                        <div class="flex items-center gap-2 text-sm font-bold text-slate-900 border-b border-slate-200 pb-2">
                            <span class="w-3 h-3 bg-indigo-600 rounded-full"></span>
                            <span>{{ $phaseName }}</span>
                            <span class="text-xs text-slate-400 font-normal">({{ $phaseSteps->count() }} step(s))</span>
                        </div>

                        <!-- Phase Step Cards -->
                        <div class="space-y-4 pl-4 border-l-2 border-indigo-100">
                            @foreach($phaseSteps as $step)
                                @php
                                    $isCompleted = ($step->status === 'completed');
                                    $typeClass = match(strtolower($step->type)) {
                                        'course' => 'bg-indigo-100 text-indigo-800',
                                        'internship' => 'bg-emerald-100 text-emerald-800',
                                        'competition' => 'bg-amber-100 text-amber-800',
                                        'scholarship' => 'bg-purple-100 text-purple-800',
                                        default => 'bg-slate-100 text-slate-800',
                                    };
                                @endphp

                                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4 hover:border-indigo-300 transition-all {{ $isCompleted ? 'bg-slate-50/70 opacity-85' : '' }}">
                                    <!-- Title & Actions Row -->
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                                        <div class="space-y-1">
                                            <div class="flex items-center gap-2">
                                                <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ $typeClass }}">
                                                    {{ $step->type }}
                                                </span>
                                                <span class="text-xs text-slate-400 font-mono">Step #{{ $step->step_order }}</span>
                                            </div>
                                            <h4 class="text-base font-bold text-slate-900 {{ $isCompleted ? 'line-through text-slate-500' : '' }}">
                                                {{ $step->step_title }}
                                            </h4>
                                        </div>

                                        <form action="{{ route('roadmap-bristi.toggle', $step->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button 
                                                type="submit"
                                                class="px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition-all border {{ $isCompleted ? 'bg-slate-200 text-slate-700 border-slate-300 hover:bg-slate-300' : 'bg-emerald-600 text-white border-emerald-600 hover:bg-emerald-700' }}"
                                            >
                                                {{ $isCompleted ? '✓ Completed' : 'Mark Completed' }}
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Why This Step is Needed -->
                                    <div class="p-3 bg-amber-50/70 border border-amber-100 rounded-xl text-xs space-y-1">
                                        <p class="font-bold text-amber-950">💡 Why This Step is Needed:</p>
                                        <p class="text-amber-900 leading-relaxed">{{ $step->why_needed }}</p>
                                    </div>

                                    <!-- What You Will Learn & Exercises -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 space-y-1">
                                            <p class="font-bold text-slate-900">📚 What You Will Learn:</p>
                                            <p class="text-slate-700 leading-relaxed">{{ $step->what_to_learn }}</p>
                                        </div>

                                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 space-y-1">
                                            <p class="font-bold text-slate-900">🧪 Practical Exercise & Projects:</p>
                                            <p class="text-slate-700 leading-relaxed">{{ $step->exercise }}</p>
                                        </div>
                                    </div>

                                    <!-- Recommended YouTube Course -->
                                    @if(isset($step->youtube_recommendation))
                                        <div class="p-4 bg-red-50/70 border border-red-100 rounded-xl space-y-2 text-xs">
                                            <p class="font-bold text-red-950 flex items-center gap-1.5">
                                                <span>▶️</span> Recommended Video Course (YouTube):
                                            </p>
                                            <div>
                                                <a href="{{ $step->youtube_recommendation['url'] }}" target="_blank" class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-3.5 py-2 rounded-xl font-bold shadow-sm transition-colors">
                                                    <span>▶️</span> Watch "{{ $step->youtube_recommendation['title'] }}" on YouTube &rarr;
                                                </a>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Schedule & Opportunity Row -->
                                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100 text-xs text-slate-500">
                                        <span>⏱️ <strong>Time Allocation:</strong> {{ $step->weekly_schedule }}</span>
                                        <span>🎓 <strong>Connected Goal:</strong> {{ $step->connected_opportunity }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Manual Step Add Card -->
    <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-6">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">+ Add Custom Milestone Step</p>
        <form method="POST" action="{{ route('roadmap-bristi.addStep') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            @csrf
            <select name="type" class="rounded-xl border border-slate-300 px-4 py-2 text-sm bg-white">
                <option value="Course">Course</option>
                <option value="Internship">Internship</option>
                <option value="Competition">Competition</option>
                <option value="Scholarship">Scholarship</option>
            </select>
            <input type="text" name="title" placeholder="Step title (e.g. Complete AWS Certification)" required class="rounded-xl border border-slate-300 px-4 py-2 text-sm bg-white">
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-4 py-2 rounded-xl">
                Add Step
            </button>
        </form>
    </div>

</div>
@endsection
