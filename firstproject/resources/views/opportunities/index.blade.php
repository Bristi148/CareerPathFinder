@extends('layout')
@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Explore Opportunities</h1>
    <p class="text-slate-500 text-sm mt-1">Discover scholarships, internships, and fellowships tailored to your career roadmap.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <!-- Filter Sidebar -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm h-fit">
        <h2 class="text-base font-semibold text-slate-800 mb-4 flex items-center gap-2">
            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
            </svg>
            Filters
        </h2>
        <form method="GET" action="{{ route('opportunities.index') }}" class="space-y-4">
            <!-- Search -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Title, country, field..."
                       class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
            </div>

            <!-- Region -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Geo Region</label>
                <select name="geo_region_id" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
                    <option value="">All Regions</option>
                    @foreach($geoRegions as $region)
                        <option value="{{ $region->id }}" {{ request('geo_region_id') == $region->id ? 'selected' : '' }}>
                            {{ $region->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Type -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Type</label>
                <select name="type" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
                    <option value="">All Types</option>
                    <option value="Scholarship" {{ request('type') == 'Scholarship' ? 'selected' : '' }}>Scholarship</option>
                    <option value="Internship" {{ request('type') == 'Internship' ? 'selected' : '' }}>Internship</option>
                    <option value="Fellowship" {{ request('type') == 'Fellowship' ? 'selected' : '' }}>Fellowship</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm py-2.5 rounded-xl transition duration-150 shadow-sm shadow-indigo-600/10">
                Apply Filters
            </button>
            
            @if(request()->anyFilled(['search', 'geo_region_id', 'type']))
                <a href="{{ route('opportunities.index') }}" class="block text-center text-xs text-slate-500 hover:text-indigo-600 transition">
                    Clear all filters
                </a>
            @endif
        </form>
    </div>

    <!-- Opportunities List -->
    <div class="md:col-span-3 space-y-4">
        @forelse($opportunities as $opp)
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-200 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full 
                            @if($opp->type == 'Scholarship') bg-emerald-50 text-emerald-700 border border-emerald-200
                            @elseif($opp->type == 'Internship') bg-blue-50 text-blue-700 border border-blue-200
                            @else bg-amber-50 text-amber-700 border border-amber-200 @endif">
                            {{ $opp->type }}
                        </span>
                        @if($opp->geoRegion)
                            <span class="text-xs font-medium text-slate-500 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $opp->geoRegion->name }}
                            </span>
                        @endif
                    </div>
                    
                    <h3 class="text-lg font-bold text-slate-800 hover:text-indigo-600 transition">
                        <a href="{{ route('opportunities.show', $opp->id) }}">{{ $opp->title }}</a>
                    </h3>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4 text-sm text-slate-600">
                        @if($opp->funding_amount)
                            <div>
                                <span class="block text-xs font-semibold text-slate-400 uppercase">Funding</span>
                                <span class="font-medium text-slate-800">${{ number_format($opp->funding_amount, 0) }}</span>
                            </div>
                        @endif
                        @if($opp->deadline)
                            <div>
                                <span class="block text-xs font-semibold text-slate-400 uppercase">Deadline</span>
                                <span class="font-medium text-slate-800">{{ $opp->deadline->format('M d, Y') }}</span>
                            </div>
                        @endif
                        @if($opp->min_gpa)
                            <div>
                                <span class="block text-xs font-semibold text-slate-400 uppercase">Min GPA</span>
                                <span class="font-medium text-slate-800">{{ $opp->min_gpa }} / 4.00</span>
                            </div>
                        @endif
                        @if($opp->required_field)
                            <div>
                                <span class="block text-xs font-semibold text-slate-400 uppercase">Field</span>
                                <span class="font-medium text-slate-800 truncate block max-w-[120px]" title="{{ $opp->required_field }}">{{ $opp->required_field }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
                    <a href="{{ route('opportunities.show', $opp->id) }}" 
                       class="text-indigo-600 hover:text-indigo-700 text-sm font-semibold flex items-center gap-1 hover:translate-x-0.5 transition duration-150">
                        View Intelligence & Success Stories
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center shadow-sm">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="text-base font-semibold text-slate-800 mb-1">No opportunities found</h3>
                <p class="text-sm text-slate-500">Try adjusting your filters or search keywords.</p>
            </div>
        @endforelse

        <div class="mt-6">
            {{ $opportunities->links() }}
        </div>
    </div>
</div>

@endsection
