@extends('layout')
@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Career Roadmap Generator</h1>
    <span class="text-xs font-semibold bg-amber-100 text-amber-700 px-3 py-1 rounded-full">In progress — Bristi</span>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6">
    <p class="text-sm text-slate-500">
        This page will generate a step-by-step path (courses, internships,
        competitions, scholarships) based on the career goal in your profile.
    </p>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6">
    <h2 class="text-lg font-semibold text-slate-800 mb-4">Steps so far</h2>

    @forelse($steps as $step)
        <div class="flex items-center justify-between py-3 border-b border-slate-100 last:border-0">
            <div>
                <p class="font-medium text-slate-800 text-sm">{{ $step->step_order }}. {{ $step->title }}</p>
                <p class="text-xs text-slate-500">{{ $step->type }}</p>
            </div>
            <span class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full">{{ $step->status }}</span>
        </div>
    @empty
        <p class="text-sm text-slate-400 italic">No steps yet — this is where the generated roadmap will appear.</p>
    @endforelse
</div>

{{-- Manual test form — lets you confirm the model/route work before you
     build the actual generation logic --}}
<div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-6">
    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-3">Dev test: add a step manually</p>
    <form method="POST" action="{{ route('roadmap-bristi.addStep') }}" class="grid grid-cols-2 gap-3">
        @csrf
        <input type="text" name="type" placeholder="Type (e.g. Course)" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">
        <input type="text" name="title" placeholder="Title" required class="rounded-lg border border-slate-300 px-4 py-2 text-sm">
        <button type="submit" class="col-span-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-4 py-2 rounded-lg">
            + Add Step
        </button>
    </form>
</div>

@endsection
