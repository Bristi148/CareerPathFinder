@extends('layout')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('opportunities.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
            &larr; Back to Opportunities Catalog
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-xs space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    {{ $opportunity->type }}
                </span>
                <h1 class="text-2xl font-black text-slate-900 mt-2">{{ $opportunity->title }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Region: <strong class="text-slate-700">{{ $opportunity->geoRegion?->name ?? 'Global' }}</strong> &middot;
                    Country: <strong class="text-slate-700">{{ $opportunity->country ?? 'Various' }}</strong>
                </p>
            </div>

            <!-- Bookmark Action -->
            <form method="POST" action="{{ route('bookmarks.store', $opportunity) }}" class="flex items-center gap-2">
                @csrf
                <select name="collection_id" class="text-xs rounded-xl border-slate-300 bg-slate-50 p-2 text-slate-700 focus:bg-white focus:ring-indigo-500">
                    @foreach($userCollections as $uc)
                        <option value="{{ $uc->id }}">📁 {{ $uc->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    Bookmark to Folder
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-slate-100">
            @if($opportunity->funding_amount)
                <div class="bg-emerald-50/50 p-4 rounded-2xl border border-emerald-100">
                    <div class="text-xs font-semibold text-emerald-700 uppercase">Funding Amount</div>
                    <div class="text-xl font-bold text-emerald-800 mt-1">${{ number_format($opportunity->funding_amount, 2) }}</div>
                </div>
            @endif
            @if($opportunity->min_gpa)
                <div class="bg-purple-50/50 p-4 rounded-2xl border border-purple-100">
                    <div class="text-xs font-semibold text-purple-700 uppercase">Minimum GPA</div>
                    <div class="text-xl font-bold text-purple-800 mt-1">{{ $opportunity->min_gpa }}</div>
                </div>
            @endif
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <div class="text-xs font-semibold text-slate-500 uppercase">Application Deadline</div>
                <div class="text-xl font-bold text-slate-900 mt-1">{{ $opportunity->deadline?->format('M d, Y') ?? 'Rolling' }}</div>
            </div>
        </div>

        @if($opportunity->required_field)
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Target Discipline / Field</h3>
                <p class="text-sm text-slate-800 bg-slate-50 p-3 rounded-xl border border-slate-100">{{ $opportunity->required_field }}</p>
            </div>
        @endif

        @if($opportunity->reports->count() > 0)
            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Historical Admissions Report</h3>
                <div class="grid grid-cols-2 gap-4">
                    @foreach($opportunity->reports as $rep)
                        <div class="bg-slate-50 p-3 rounded-xl text-xs">
                            <span class="text-slate-500">Acceptance Rate:</span> <strong>{{ $rep->acceptance_rate }}%</strong><br>
                            <span class="text-slate-500">Average Admitted GPA:</span> <strong>{{ $rep->avg_gpa }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="pt-4 flex justify-between items-center border-t border-slate-100">
            <form method="POST" action="{{ route('bookmarks.moveToTracker', $opportunity) }}">
                @csrf
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    Move to Application Tracker (Kanban) &rarr;
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
