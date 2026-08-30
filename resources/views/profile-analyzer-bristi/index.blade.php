@extends('layout')
@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-slate-800">AI Profile Analyzer</h1>
    <span class="text-xs font-semibold bg-amber-100 text-amber-700 px-3 py-1 rounded-full">In progress — Bristi</span>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6">
    <p class="text-sm text-slate-500">
        This page will analyze your profile against an opportunity's requirements
        and highlight missing qualifications or skills.
    </p>
</div>

{{-- Your current profile data, so you can build against real values --}}
<div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-6">
    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-3">Current profile snapshot (for dev reference)</p>
    @if($profile)
        <p class="text-sm text-slate-600 mb-2"><span class="font-medium">Career goal:</span> {{ $profile->career_goal ?: '—' }}</p>
        <p class="text-sm text-slate-600"><span class="font-medium">Skills:</span>
            {{ $profile->skills->pluck('name')->implode(', ') ?: 'None added yet' }}
        </p>
    @else
        <p class="text-sm text-slate-400 italic">No profile found for this user yet.</p>
    @endif
</div>

@endsection
