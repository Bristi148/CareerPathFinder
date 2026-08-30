@extends('layout')
@section('content')

<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Your CV</h1>
        <div class="flex gap-3">
            <form method="POST" action="{{ route('cv-builder.restart') }}">
                @csrf
                <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-4 py-2 rounded-lg transition">
                    Rebuild
                </button>
            </form>
            <a href="{{ route('cv-builder.download') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                Download PDF
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-10 cv-content">
        {!! $cv->raw_text !!}
    </div>
</div>

<style>
    .cv-content h2 { color: #4338ca; font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 1.5rem; margin-bottom: 0.5rem; }
    .cv-content h2:first-child { margin-top: 0; }
    .cv-content p, .cv-content li { color: #334155; font-size: 0.9rem; line-height: 1.6; }
    .cv-content ul { margin-left: 1.25rem; list-style: disc; }
</style>

@endsection
