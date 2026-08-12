@extends('layout')

@section('content')
<div class="space-y-8">
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-purple-700 via-indigo-700 to-indigo-900 rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold text-purple-100 mb-4 border border-white/20">
                <svg class="w-4 h-4 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                AI Powered Smart Recommendation Engine (Feature 2)
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Recommended Opportunities For You
            </h1>
            <p class="mt-3 text-purple-100 text-base leading-relaxed">
                Ranked specifically for your academic degree, career goals, GPA, and skill set.
            </p>
        </div>
        <div class="absolute -right-12 -bottom-12 w-72 h-72 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <!-- User Profile Metrics & Snapshot Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Your Matching Profile Profile Snapshot</h3>
                <p class="text-xs text-slate-500">Based on data from your profile, educations, and skills records</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-600 hover:text-indigo-700 hover:bg-indigo-50 px-3 py-1.5 rounded-xl border border-indigo-200 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Update Profile Data
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
            <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                <span class="text-slate-400 font-medium block uppercase tracking-wider">Career Goal</span>
                <span class="font-bold text-slate-800 text-sm truncate block mt-0.5">
                    {{ $profile->career_goal ?? 'Not specified' }}
                </span>
            </div>

            <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                <span class="text-slate-400 font-medium block uppercase tracking-wider">Highest Recorded GPA</span>
                <span class="font-bold text-slate-800 text-sm block mt-0.5">
                    {{ $highestGpa ? number_format($highestGpa, 2) : 'No GPA added' }}
                </span>
            </div>

            <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                <span class="text-slate-400 font-medium block uppercase tracking-wider">Indexed Skills</span>
                <span class="font-bold text-slate-800 text-sm block mt-0.5">
                    {{ count($userSkills) }} skill(s) logged
                </span>
            </div>

            <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                <span class="text-slate-400 font-medium block uppercase tracking-wider">Profile Completeness</span>
                <span class="font-bold text-indigo-600 text-sm block mt-0.5">
                    {{ $profile->completion_percent ?? 50 }}% Completed
                </span>
            </div>
        </div>
    </div>

    <!-- Category Quick Filters -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
        <a href="{{ route('recommendations-mahadiat.index') }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition shrink-0 border {{ $activeType == 'all' ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50 hover:text-slate-900' }}">
            All Recommended Types
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('recommendations-mahadiat.index', ['type' => $cat]) }}"
               class="px-4 py-2 rounded-xl text-sm font-medium transition shrink-0 border {{ $activeType == $cat ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50 hover:text-slate-900' }}">
                {{ $cat }}
            </a>
        @endforeach
    </div>

    <!-- Recommendations Listing Grid -->
    @if($recommendations->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($recommendations as $item)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-5 relative">
                    <!-- Top Match Score Bar & Type Badge -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold border bg-slate-100 text-slate-700 border-slate-200">
                                {{ $item->type }}
                            </span>

                            <!-- Match Score Percentage Badge -->
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold border {{ $item->badge_bg }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                {{ $item->match_score }}% Match
                            </div>
                        </div>

                        <!-- Match Score Progress Bar Visual -->
                        <div class="space-y-1">
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="{{ $item->gauge_bg }} h-2 rounded-full transition-all duration-500" style="width: {{ $item->match_score }}%"></div>
                            </div>
                        </div>

                        <!-- Title & Field -->
                        <div>
                            <h3 class="text-base font-bold text-slate-900 line-clamp-2 hover:text-indigo-600 transition">
                                <a href="{{ route('opportunities-mahadiat.show', $item->id) }}">
                                    {{ $item->title }}
                                </a>
                            </h3>
                            @if($item->required_field)
                                <p class="mt-1 text-xs text-slate-500 font-medium">
                                    Field: <span class="text-slate-800 font-semibold">{{ $item->required_field }}</span>
                                </p>
                            @endif
                        </div>

                        <!-- Match Factors & Key Specs -->
                        <div class="bg-slate-50 rounded-xl p-3 border border-slate-100 space-y-2 text-xs">
                            <span class="text-slate-400 font-semibold uppercase tracking-wider block text-[10px]">Why Recommended</span>
                            <div class="flex flex-wrap gap-1">
                                @foreach($item->match_reasons as $reason)
                                    <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-slate-700 font-medium text-[11px]">
                                        ✓ {{ $reason }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="pt-2 border-t border-slate-200/60 flex items-center justify-between text-slate-600">
                                <span>Country: <strong>{{ $item->country ?? 'Global' }}</strong></span>
                                <span>Min GPA: <strong>{{ $item->min_gpa ?? 'None' }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Action Button -->
                    <div class="pt-4 border-t border-slate-100">
                        <a href="{{ route('opportunities-mahadiat.show', $item->id) }}" 
                           class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold py-2.5 px-4 rounded-xl transition inline-flex items-center justify-center gap-2 shadow-sm">
                            View Full Opportunity Details
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
            <h3 class="text-lg font-bold text-slate-800">No recommendations found</h3>
            <p class="mt-1 text-sm text-slate-500">Try updating your profile details to unlock more personalized matches.</p>
        </div>
    @endif
</div>
@endsection
