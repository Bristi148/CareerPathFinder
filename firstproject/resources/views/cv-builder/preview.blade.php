@extends('layout')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <!-- Header & Action Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">ATS CV Preview</h1>
            <p class="text-xs text-slate-500 mt-0.5">High-efficiency, ATS-optimized layout formatted for employer screenings.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('cv-builder.show') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-semibold border border-slate-300 transition-colors">
                ✏️ Edit Content
            </a>
            <a href="{{ route('cv-builder.download') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-xl text-sm font-bold shadow-md transition-colors flex items-center gap-2">
                <span>⬇️</span> Download PDF
            </a>
        </div>
    </div>

    <!-- Live CV Rendering Container -->
    <div class="bg-white rounded-2xl border border-slate-300 p-8 shadow-md">
        {!! $cv->raw_text !!}
    </div>

</div>
@endsection
