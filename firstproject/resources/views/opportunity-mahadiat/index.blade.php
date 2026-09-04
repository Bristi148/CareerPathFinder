@extends('layout')

@section('content')
<div class="space-y-8">
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-indigo-800 rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold text-indigo-100 mb-4 border border-white/20">
                <svg class="w-4 h-4 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                </svg>
                Career Pathfinder Feature 1
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Opportunity Aggregation System
            </h1>
            <p class="mt-3 text-indigo-100 text-base leading-relaxed">
                Discover scholarships, internships, jobs, fellowships, grants, competitions, and training programs tailored for your academic and career goals.
            </p>
        </div>
        <!-- Abstract background pattern -->
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
    </div>

    <!-- Quick Category Pills Filter -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
        <a href="{{ route('opportunities-mahadiat.index', array_merge(request()->except(['type', 'page']))) }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition shrink-0 border {{ !request('type') || request('type') == 'all' ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50 hover:text-slate-900' }}">
            All Categories
            <span class="ml-1.5 px-2 py-0.5 text-xs rounded-full {{ !request('type') || request('type') == 'all' ? 'bg-indigo-700 text-white' : 'bg-slate-100 text-slate-600' }}">
                {{ $totalOpportunities }}
            </span>
        </a>

        @foreach($categories as $cat)
            @php
                $isActive = request('type') === $cat;
                $count = $typeCounts[$cat] ?? 0;
            @endphp
            <a href="{{ route('opportunities-mahadiat.index', array_merge(request()->except(['page']), ['type' => $cat])) }}"
               class="px-4 py-2 rounded-xl text-sm font-medium transition shrink-0 border {{ $isActive ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50 hover:text-slate-900' }}">
                {{ $cat }}
                <span class="ml-1.5 px-2 py-0.5 text-xs rounded-full {{ $isActive ? 'bg-indigo-700 text-white' : 'bg-slate-100 text-slate-600' }}">
                    {{ $count }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Search & Filter Controls -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <form method="GET" action="{{ route('opportunities-mahadiat.index') }}" class="space-y-4">
            <!-- Preserve active type filter if present -->
            @if(request('type'))
                <input type="hidden" name="type" value="{{ request('type') }}">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Keyword Search -->
                <div class="md:col-span-2 relative">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Search Keywords</label>
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Search title, field, or country..." 
                               class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Country Dropdown -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Country</label>
                    <select name="country" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition">
                        <option value="">All Countries</option>
                        @foreach($countries as $cnt)
                            <option value="{{ $cnt }}" {{ request('country') == $cnt ? 'selected' : '' }}>
                                {{ $cnt }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Sort By -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Sort By</label>
                    <select name="sort" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition">
                        <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Newest Listed</option>
                        <option value="deadline_asc" {{ request('sort') == 'deadline_asc' ? 'selected' : '' }}>Deadline (Earliest)</option>
                        <option value="funding_desc" {{ request('sort') == 'funding_desc' ? 'selected' : '' }}>Funding (Highest)</option>
                        <option value="gpa_asc" {{ request('sort') == 'gpa_asc' ? 'selected' : '' }}>Min GPA (Lowest)</option>
                    </select>
                </div>
            </div>

            <!-- Extended Filters & Actions -->
            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4 text-xs font-medium text-slate-600">
                    <!-- Max GPA Filter -->
                    <div class="flex items-center gap-2">
                        <span class="text-slate-500">Max required GPA:</span>
                        <input type="number" step="0.1" min="0" max="4.0" name="max_gpa" value="{{ request('max_gpa') }}" placeholder="e.g. 3.5" class="w-24 px-2.5 py-1 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center gap-2 ml-auto">
                    @if(request()->anyFilled(['search', 'type', 'country', 'max_gpa', 'sort']))
                        <a href="{{ route('opportunities-mahadiat.index') }}" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition">
                            Reset Filters
                        </a>
                    @endif
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition shadow-sm flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Apply Filters
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Overview Header -->
    <div class="flex items-center justify-between text-sm text-slate-500 px-1">
        <div>
            Showing <span class="font-semibold text-slate-800">{{ $opportunities->firstItem() ?? 0 }}</span> - 
            <span class="font-semibold text-slate-800">{{ $opportunities->lastItem() ?? 0 }}</span> of 
            <span class="font-semibold text-slate-800">{{ $opportunities->total() }}</span> opportunities
        </div>
    </div>

    <!-- Opportunities Grid -->
    @if($opportunities->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($opportunities as $item)
                @php
                    // Dynamic styling badge colors by category type
                    $badgeStyles = [
                        'Scholarship'      => 'bg-purple-50 text-purple-700 border-purple-200',
                        'Internship'       => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'Job'              => 'bg-blue-50 text-blue-700 border-blue-200',
                        'Fellowship'       => 'bg-amber-50 text-amber-700 border-amber-200',
                        'Grant'            => 'bg-rose-50 text-rose-700 border-rose-200',
                        'Competition'      => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                        'Training Program' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                    ];
                    $badgeClass = $badgeStyles[$item->type] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                @endphp

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between relative group">
                    <div class="space-y-4">
                        <!-- Top Metadata Row -->
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                {{ $item->type }}
                            </span>
                            @if($item->country)
                                <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-500">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    {{ $item->country }}
                                </span>
                            @endif
                        </div>

                        <!-- Card Title -->
                        <div>
                            <h3 class="text-base font-bold text-slate-900 group-hover:text-indigo-600 transition line-clamp-2">
                                <a href="{{ route('opportunities-mahadiat.show', $item->id) }}">
                                    {{ $item->title }}
                                </a>
                            </h3>
                            @if($item->required_field)
                                <p class="mt-1 text-xs text-slate-500 font-medium line-clamp-1">
                                    Field: <span class="text-slate-700 font-semibold">{{ $item->required_field }}</span>
                                </p>
                            @endif
                        </div>

                        <!-- Key Specs List -->
                        <div class="bg-slate-50 rounded-xl p-3 space-y-2 border border-slate-100 text-xs">
                            <div class="flex items-center justify-between text-slate-600">
                                <span class="text-slate-400">Funding / Reward:</span>
                                <span class="font-bold text-slate-800">
                                    {{ $item->funding_amount ? '$' . number_format($item->funding_amount, 2) : 'Fully Funded / N/A' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-slate-600">
                                <span class="text-slate-400">Min GPA Required:</span>
                                <span class="font-bold text-slate-800">
                                    {{ $item->min_gpa ? number_format($item->min_gpa, 2) : 'None' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-slate-600">
                                <span class="text-slate-400">Application Deadline:</span>
                                <span class="font-medium {{ $item->deadline && \Carbon\Carbon::parse($item->deadline)->isPast() ? 'text-red-600 font-bold' : 'text-slate-800' }}">
                                    {{ $item->deadline ? \Carbon\Carbon::parse($item->deadline)->format('M d, Y') : 'Open / Rolling' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Action Button -->
                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <a href="{{ route('opportunities-mahadiat.show', $item->id) }}" 
                           class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold py-2.5 px-4 rounded-xl transition inline-flex items-center justify-center gap-2 shadow-sm">
                            View Details & Requirements
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pt-4">
            {{ $opportunities->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
            <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800">No opportunities match your criteria</h3>
            <p class="mt-1 text-sm text-slate-500 max-w-md mx-auto">
                Try expanding your search terms, selecting "All Categories", or removing specific GPA / country filters.
            </p>
            <div class="mt-6">
                <a href="{{ route('opportunities-mahadiat.index') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2.5 rounded-xl transition shadow-sm">
                    Clear All Filters
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
