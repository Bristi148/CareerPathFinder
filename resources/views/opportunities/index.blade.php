@extends('layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                <span class="p-2.5 bg-indigo-600 text-white rounded-xl shadow-md">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                Explore Opportunities
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Discover scholarships, dream universities, and summer internships worldwide. Bookmark them directly into your personal folders!
            </p>
        </div>
        <div>
            <a href="{{ route('bookmarks.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50 transition shadow-xs">
                📁 My Bookmarks & Folders
            </a>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs mb-8">
        <form method="GET" action="{{ route('opportunities.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label for="search_input" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Search Catalog</label>
                <input type="text" id="search_input" name="q" value="{{ $search }}" placeholder="Search by title, country, or discipline..."
                       class="w-full text-sm rounded-xl border-slate-300 bg-slate-50 p-2.5 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label for="type_select" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Category / Type</label>
                <select id="type_select" name="type" class="w-full text-sm rounded-xl border-slate-300 bg-slate-50 p-2.5 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="all">All Types</option>
                    <option value="Scholarship" {{ $selectedType === 'Scholarship' ? 'selected' : '' }}>Scholarship</option>
                    <option value="Dream University" {{ $selectedType === 'Dream University' ? 'selected' : '' }}>Dream University</option>
                    <option value="Summer Internship" {{ $selectedType === 'Summer Internship' ? 'selected' : '' }}>Summer Internship</option>
                    <option value="Fellowship" {{ $selectedType === 'Fellowship' ? 'selected' : '' }}>Fellowship</option>
                </select>
            </div>
            <div>
                <label for="region_select" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Geo Region</label>
                <select id="region_select" name="region" class="w-full text-sm rounded-xl border-slate-300 bg-slate-50 p-2.5 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="all">All Regions</option>
                    @foreach($regions as $reg)
                        <option value="{{ $reg->id }}" {{ $selectedRegion == $reg->id ? 'selected' : '' }}>{{ $reg->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-4 flex justify-end gap-2 pt-2">
                <a href="{{ route('opportunities.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Reset
                </a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    Filter Opportunities
                </button>
            </div>
        </form>
    </div>

    <!-- Opportunities Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($opportunities as $opp)
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs hover:shadow-md transition flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                            {{ $opp->type }}
                        </span>
                        @if($opp->geoRegion)
                            <span class="text-xs font-semibold text-slate-500">
                                🌐 {{ $opp->geoRegion->name }}
                            </span>
                        @endif
                    </div>

                    <h2 class="text-lg font-bold text-slate-900 leading-snug">
                        <a href="{{ route('opportunities.show', $opp) }}" class="hover:text-indigo-600 transition">
                            {{ $opp->title }}
                        </a>
                    </h2>

                    @if($opp->country)
                        <p class="text-xs text-slate-600">
                            📍 <strong>Country:</strong> {{ $opp->country }}
                        </p>
                    @endif

                    @if($opp->required_field)
                        <p class="text-xs text-slate-600">
                            🎯 <strong>Discipline:</strong> {{ $opp->required_field }}
                        </p>
                    @endif

                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100">
                        @if($opp->funding_amount)
                            <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                💰 ${{ number_format($opp->funding_amount, 2) }}
                            </span>
                        @endif
                        @if($opp->min_gpa)
                            <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                Min GPA: {{ $opp->min_gpa }}
                            </span>
                        @endif
                    </div>

                    <div class="text-xs font-medium text-slate-600">
                        Deadline: <strong class="text-slate-900">{{ $opp->deadline?->format('M d, Y') ?? 'Rolling' }}</strong>
                        @if($opp->days_remaining !== null)
                            <span class="ml-1 font-bold {{ $opp->days_remaining > 0 ? 'text-amber-600' : 'text-rose-600' }}">
                                ({{ $opp->days_remaining > 0 ? $opp->days_remaining . ' days left' : 'Expired' }})
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Bookmark Button & Modal Trigger -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                    <form method="POST" action="{{ route('bookmarks.store', $opp) }}" class="flex-1">
                        @csrf
                        <div class="flex items-center gap-1.5">
                            <select name="collection_id" class="text-xs rounded-xl border-slate-200 bg-slate-50 text-slate-700 py-1.5 pl-2 pr-6 flex-1 focus:ring-indigo-500 focus:border-indigo-500">
                                @foreach($userCollections as $uc)
                                    <option value="{{ $uc->id }}">📁 {{ $uc->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition shadow-2xs whitespace-nowrap">
                                + Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-slate-200">
                <p class="text-slate-500 text-sm">No opportunities matched your criteria.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
