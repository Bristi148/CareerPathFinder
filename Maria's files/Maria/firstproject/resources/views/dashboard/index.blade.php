@extends('layout')
@section('content')

<div class="bg-gradient-to-r from-indigo-600 to-indigo-500 rounded-2xl p-8 text-white mb-8 shadow-sm">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-indigo-100 text-sm font-medium mb-1">Welcome back, {{ auth()->user()->name }}</p>
            <h1 class="text-2xl font-bold">Your Dashboard</h1>
        </div>
        <a href="{{ route('profile.edit') }}"
           class="bg-white/15 hover:bg-white/25 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
            Edit Profile
        </a>
    </div>

    <div class="flex items-center gap-4 mt-6">
        <div class="flex-1 h-3 bg-white/25 rounded-full overflow-hidden">
            <div class="h-full bg-white rounded-full transition-all" style="width: {{ $profile->completion_percent }}%"></div>
        </div>
        <span class="text-sm font-semibold whitespace-nowrap">{{ $profile->completion_percent }}% complete</span>
    </div>
</div>

{{-- Future plan --}}
<div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6 shadow-sm">
    <h2 class="text-lg font-semibold text-slate-800 mb-4">Your Future Plan</h2>
    @if($profile->career_goal)
        <p class="text-slate-700">{{ $profile->career_goal }}</p>
    @else
        <p class="text-sm text-slate-400 italic">Not set yet — <a href="{{ route('profile.edit') }}" class="text-indigo-600 hover:underline">add your career goal</a>.</p>
    @endif
    @if($profile->language_proficiency)
        <p class="text-sm text-slate-500 mt-2">{{ $profile->language_proficiency }}</p>
    @endif
</div>

<div class="grid grid-cols-2 gap-6 mb-6">
    {{-- Education --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-800 mb-4">Education</h2>
        @forelse($profile->educations as $edu)
            <div class="mb-3 pb-3 border-b border-slate-100 last:border-0 last:mb-0 last:pb-0">
                <p class="font-medium text-slate-800 text-sm">{{ $edu->institution }}</p>
                <p class="text-xs text-slate-500">{{ $edu->degree ?: 'No degree specified' }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-400 italic">None added yet.</p>
        @endforelse
    </div>

    {{-- Work Experience --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-800 mb-4">Work Experience</h2>
        @forelse($profile->workExperiences as $we)
            <div class="mb-3 pb-3 border-b border-slate-100 last:border-0 last:mb-0 last:pb-0">
                <p class="font-medium text-slate-800 text-sm">{{ $we->role ?: 'Role not specified' }}</p>
                <p class="text-xs text-slate-500">{{ $we->company }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-400 italic">None added yet.</p>
        @endforelse
    </div>
</div>

{{-- Skills --}}
<div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6 shadow-sm">
    <h2 class="text-lg font-semibold text-slate-800 mb-4">Skills</h2>
    <div class="flex flex-wrap gap-2">
        @forelse($profile->skills as $skill)
            <span class="text-sm bg-indigo-50 text-indigo-700 font-medium px-3 py-1.5 rounded-full">
                {{ $skill->name }} <span class="text-indigo-400">&middot; {{ $skill->level }}</span>
            </span>
        @empty
            <p class="text-sm text-slate-400 italic">None added yet.</p>
        @endforelse
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <a href="{{ route('cv-builder.show') }}" class="bg-indigo-50 border border-indigo-200 rounded-2xl p-5 text-center hover:bg-indigo-100 transition">
        <p class="text-sm font-semibold text-indigo-700">AI CV Builder</p>
        <p class="text-xs text-indigo-500 mt-1">Build & download &rarr;</p>
    </a>
    <a href="{{ route('profile-analyzer-bristi.show') }}" class="bg-indigo-50 border border-indigo-200 rounded-2xl p-5 text-center hover:bg-indigo-100 transition">
        <p class="text-sm font-semibold text-indigo-700">AI Profile Analyzer</p>
        <p class="text-xs text-indigo-500 mt-1">Check eligibility &rarr;</p>
    </a>
    <a href="{{ route('roadmap-bristi.show') }}" class="bg-indigo-50 border border-indigo-200 rounded-2xl p-5 text-center hover:bg-indigo-100 transition">
        <p class="text-sm font-semibold text-indigo-700">Career Roadmap</p>
        <p class="text-xs text-indigo-500 mt-1">View target timeline &rarr;</p>
    </a>
    <a href="{{ route('opportunities.index') }}" class="bg-indigo-50 border border-indigo-200 rounded-2xl p-5 text-center hover:bg-indigo-100 transition">
        <p class="text-sm font-semibold text-indigo-700">Opportunities</p>
        <p class="text-xs text-indigo-500 mt-1">Explore & Track &rarr;</p>
    </a>
</div>

@endsection
