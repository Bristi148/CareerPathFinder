@extends('layout')

@section('content')
<div class="space-y-8">
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-slate-800 via-indigo-950 to-slate-900 rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold text-indigo-200 mb-4 border border-white/20">
                <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                Advanced Search & Multi-Filter System (Feature 3)
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Advanced Opportunity Finder
            </h1>
            <p class="mt-3 text-slate-300 text-base leading-relaxed">
                Filter across degree levels, funding limits, country regions, fields of study, deadlines, and minimum GPA requirements simultaneously.
            </p>
        </div>
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <!-- Layout Container: Left Sidebar Filters + Right Results -->
    <div class="flex flex-col lg:flex-row gap-8 items-start">

        <!-- Left Sidebar Filter Panel -->
        <div class="w-full lg:w-80 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm shrink-0 sticky top-24">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                    Filter Parameters
                </h3>
                @if(request()->anyFilled(['q', 'type', 'country', 'required_field', 'min_funding', 'max_funding', 'max_gpa', 'deadline_status', 'sort']))
                    <a href="{{ route('search-mahadiat.index') }}" class="text-xs font-semibold text-red-500 hover:text-red-700 transition">
                        Reset All
                    </a>
                @endif
            </div>

            <form method="GET" action="{{ route('search-mahadiat.index') }}" class="space-y-5 text-xs">
                <!-- 1. Search Query -->
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Keywords</label>
                    <input type="text" 
                           name="q" 
                           value="{{ request('q') }}" 
                           placeholder="Search keywords..." 
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:outline-none transition">
                </div>

                <!-- 2. Opportunity Type / Category -->
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Opportunity Category</label>
                    <select name="type" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:outline-none transition">
                        <option value="all">All Categories</option>
                        @foreach($allTypes as $t)
                            <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>
                                {{ $t }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 3. Country / Location -->
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Country / Region</label>
                    <select name="country" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:outline-none transition">
                        <option value="all">All Countries</option>
                        @foreach($countries as $cnt)
                            <option value="{{ $cnt }}" {{ request('country') == $cnt ? 'selected' : '' }}>
                                {{ $cnt }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 4. Field of Study -->
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Field of Study</label>
                    <select name="required_field" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:outline-none transition">
                        <option value="all">All Fields</option>
                        @foreach($fields as $fld)
                            <option value="{{ $fld }}" {{ request('required_field') == $fld ? 'selected' : '' }}>
                                {{ $fld }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 5. Funding Range -->
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Funding Amount Range ($)</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="min_funding" value="{{ request('min_funding') }}" placeholder="Min $" class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <input type="number" name="max_funding" value="{{ request('max_funding') }}" placeholder="Max $" class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    </div>
                </div>

                <!-- 6. GPA Requirement Ceiling -->
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Max Required GPA Threshold</label>
                    <input type="number" step="0.1" min="0" max="4.0" name="max_gpa" value="{{ request('max_gpa') }}" placeholder="e.g. 3.5" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:outline-none transition">
                    <span class="text-[10px] text-slate-400 mt-1 block">Filters out programs requiring GPA higher than this</span>
                </div>

                <!-- 7. Deadline Status -->
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Deadline Status</label>
                    <select name="deadline_status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:outline-none transition">
                        <option value="all" {{ request('deadline_status') == 'all' ? 'selected' : '' }}>All Statuses</option>
                        <option value="active" {{ request('deadline_status', 'active') == 'active' ? 'selected' : '' }}>Active / Open</option>
                        <option value="upcoming" {{ request('deadline_status') == 'upcoming' ? 'selected' : '' }}>Closing Soon (30 Days)</option>
                        <option value="past" {{ request('deadline_status') == 'past' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>

                <!-- 8. Sort Order -->
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Sort Order</label>
                    <select name="sort" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:outline-none transition">
                        <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Newest First</option>
                        <option value="funding_desc" {{ request('sort') == 'funding_desc' ? 'selected' : '' }}>Funding: High to Low</option>
                        <option value="funding_asc" {{ request('sort') == 'funding_asc' ? 'selected' : '' }}>Funding: Low to High</option>
                        <option value="deadline_asc" {{ request('sort') == 'deadline_asc' ? 'selected' : '' }}>Deadline: Earliest First</option>
                        <option value="gpa_asc" {{ request('sort') == 'gpa_asc' ? 'selected' : '' }}>Min GPA: Lowest First</option>
                    </select>
                </div>

                <!-- Apply Filters Action Button -->
                <div class="pt-3 border-t border-slate-100 space-y-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-xl transition shadow-sm inline-flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Search Opportunities
                    </button>
                    
                    @if(request()->anyFilled(['q', 'type', 'country', 'required_field', 'min_funding', 'max_funding', 'max_gpa', 'deadline_status', 'sort']))
                        <a href="{{ route('search-mahadiat.index') }}" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2 px-4 rounded-xl transition inline-flex items-center justify-center text-xs">
                            Clear Filters
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Right Main Results Area -->
        <div class="flex-1 space-y-6 w-full">
            <!-- Results Bar & Active Filter Chips -->
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-wrap items-center justify-between gap-4">
                <div class="text-sm font-medium text-slate-600">
                    Found <span class="font-bold text-slate-900">{{ $opportunities->total() }}</span> matching opportunities
                </div>

                <!-- Active Filter Badges -->
                <div class="flex flex-wrap items-center gap-1.5">
                    @if(request('q'))
                        <span class="px-2.5 py-1 rounded-full text-xs bg-indigo-50 text-indigo-700 border border-indigo-200">
                            Query: "{{ request('q') }}"
                        </span>
                    @endif
                    @if(request('type') && request('type') !== 'all')
                        <span class="px-2.5 py-1 rounded-full text-xs bg-purple-50 text-purple-700 border border-purple-200">
                            Type: {{ request('type') }}
                        </span>
                    @endif
                    @if(request('country') && request('country') !== 'all')
                        <span class="px-2.5 py-1 rounded-full text-xs bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Country: {{ request('country') }}
                        </span>
                    @endif
                    @if(request('max_gpa'))
                        <span class="px-2.5 py-1 rounded-full text-xs bg-amber-50 text-amber-700 border border-amber-200">
                            Max GPA ≤ {{ request('max_gpa') }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Opportunities Cards Grid -->
            @if($opportunities->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($opportunities as $item)
                        @php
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

                        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4">
                            <div class="space-y-3">
                                <!-- Badge & Country -->
                                <div class="flex items-center justify-between">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                        {{ $item->type }}
                                    </span>
                                    @if($item->country)
                                        <span class="text-xs font-medium text-slate-500">
                                            📍 {{ $item->country }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Title & Field -->
                                <div>
                                    <h3 class="text-base font-bold text-slate-900 hover:text-indigo-600 transition line-clamp-2">
                                        <a href="{{ route('opportunities-mahadiat.show', $item->id) }}">
                                            {{ $item->title }}
                                        </a>
                                    </h3>
                                    @if($item->required_field)
                                        <p class="text-xs text-slate-500 font-medium mt-1">
                                            Field: <span class="text-slate-800 font-semibold">{{ $item->required_field }}</span>
                                        </p>
                                    @endif
                                </div>

                                <!-- Key Specs Box -->
                                <div class="bg-slate-50 rounded-xl p-3 space-y-1.5 text-xs border border-slate-100">
                                    <div class="flex items-center justify-between text-slate-600">
                                        <span>Funding:</span>
                                        <span class="font-bold text-slate-900">
                                            {{ $item->funding_amount ? '$' . number_format($item->funding_amount, 2) : 'Fully Funded' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between text-slate-600">
                                        <span>Min GPA:</span>
                                        <span class="font-bold text-slate-900">
                                            {{ $item->min_gpa ? number_format($item->min_gpa, 2) : 'None' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between text-slate-600">
                                        <span>Deadline:</span>
                                        <span class="font-medium {{ $item->deadline && \Carbon\Carbon::parse($item->deadline)->isPast() ? 'text-red-600 font-bold' : 'text-slate-800' }}">
                                            {{ $item->deadline ? \Carbon\Carbon::parse($item->deadline)->format('M d, Y') : 'Rolling' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Link -->
                            <div class="pt-3 border-t border-slate-100">
                                <a href="{{ route('opportunities-mahadiat.show', $item->id) }}" 
                                   class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold py-2.5 px-4 rounded-xl transition inline-flex items-center justify-center gap-2 shadow-sm">
                                    View Details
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
                <!-- Empty Search Result State -->
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
                    <div class="w-16 h-16 bg-slate-100 text-slate-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">No opportunities found matching your filters</h3>
                    <p class="mt-1 text-sm text-slate-500">Try loosening your max GPA ceiling, expanding funding ranges, or clearing specific country filters.</p>
                    <div class="mt-6">
                        <a href="{{ route('search-mahadiat.index') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2.5 rounded-xl transition shadow-sm">
                            Reset Search Filters
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
