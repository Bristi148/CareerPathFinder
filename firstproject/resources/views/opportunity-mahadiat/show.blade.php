@extends('layout')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Navigation Breadcrumb -->
    <nav class="flex items-center text-sm text-slate-500 gap-2">
        <a href="{{ route('opportunities-mahadiat.index') }}" class="hover:text-indigo-600 transition flex items-center gap-1 font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Opportunities
        </a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-800 font-semibold truncate max-w-xs">{{ $opportunity->title }}</span>
    </nav>

    <!-- Main Opportunity Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-8">
        <!-- Header & Category Badge -->
        <div class="space-y-4 pb-6 border-b border-slate-100">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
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
                        $badgeClass = $badgeStyles[$opportunity->type] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                    @endphp
                    <span class="px-3.5 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                        {{ $opportunity->type }}
                    </span>
                    
                    @if($opportunity->deadline)
                        @if(\Carbon\Carbon::parse($opportunity->deadline)->isPast())
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                Deadline Passed
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-200">
                                Active Opportunity
                            </span>
                        @endif
                    @endif
                </div>

                <span class="text-xs text-slate-400 font-medium">
                    ID #{{ $opportunity->id }} • Added {{ $opportunity->created_at ? $opportunity->created_at->format('M d, Y') : 'Recently' }}
                </span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                {{ $opportunity->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-6 text-sm text-slate-600 font-medium pt-2">
                @if($opportunity->country)
                    <div class="flex items-center gap-1.5 text-slate-700">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Location: <strong class="text-slate-900">{{ $opportunity->country }}</strong></span>
                    </div>
                @endif

                @if($opportunity->required_field)
                    <div class="flex items-center gap-1.5 text-slate-700">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                        </svg>
                        <span>Field of Study: <strong class="text-slate-900">{{ $opportunity->required_field }}</strong></span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Specifications Breakdown Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Funding Card -->
            <div class="bg-indigo-50/60 border border-indigo-100 rounded-xl p-4 space-y-1">
                <span class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">Funding / Stipend</span>
                <p class="text-xl font-extrabold text-indigo-950">
                    {{ $opportunity->funding_amount ? '$' . number_format($opportunity->funding_amount, 2) : 'Fully Funded' }}
                </p>
                <p class="text-xs text-indigo-600/80">Estimated financial support</p>
            </div>

            <!-- GPA Requirement Card -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-1">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Min GPA Requirement</span>
                <p class="text-xl font-extrabold text-slate-900">
                    {{ $opportunity->min_gpa ? number_format($opportunity->min_gpa, 2) : 'No Minimum' }}
                </p>
                <p class="text-xs text-slate-500">Cumulative GPA benchmark</p>
            </div>

            <!-- Deadline Card -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-1">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Application Deadline</span>
                <p class="text-xl font-extrabold text-slate-900">
                    {{ $opportunity->deadline ? \Carbon\Carbon::parse($opportunity->deadline)->format('M d, Y') : 'Rolling Basis' }}
                </p>
                <p class="text-xs text-slate-500">
                    {{ $opportunity->deadline ? \Carbon\Carbon::parse($opportunity->deadline)->diffForHumans() : 'Open all year' }}
                </p>
            </div>
        </div>

        <!-- Detailed Breakdown -->
        <div class="space-y-4 pt-2">
            <h2 class="text-lg font-bold text-slate-900">Opportunity Highlights & Requirements</h2>
            
            <ul class="space-y-3 text-sm text-slate-700">
                <li class="flex items-start gap-3">
                    <div class="w-5 h-5 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <span>Categorized under <strong>{{ $opportunity->type }}</strong> program directory.</span>
                </li>

                <li class="flex items-start gap-3">
                    <div class="w-5 h-5 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <span>Targeted Discipline: <strong>{{ $opportunity->required_field ?? 'Open to all academic backgrounds' }}</strong>.</span>
                </li>

                <li class="flex items-start gap-3">
                    <div class="w-5 h-5 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <span>Location Jurisdiction: <strong>{{ $opportunity->country ?? 'Global / Remote' }}</strong>.</span>
                </li>

                <li class="flex items-start gap-3">
                    <div class="w-5 h-5 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <span>Minimum Academic GPA standard required for eligibility: <strong>{{ $opportunity->min_gpa ?? 'N/A' }}</strong>.</span>
                </li>
            </ul>
        </div>

        <!-- Action Bar -->
        <div class="pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('opportunities-mahadiat.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                ← Back to All Opportunities
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('eligibility-mahadiat.check', $opportunity->id) }}" 
                   class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition shadow-md flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Check My Eligibility
                </a>

                <button onclick="alert('Opportunity application tracker logged for User ID {{ $userId }}!')" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition shadow-md flex items-center gap-2">
                    Apply Now
                </button>
            </div>
        </div>

    </div>

    <!-- Related Opportunities Section -->
    @if($relatedOpportunities->count() > 0)
        <div class="space-y-4 pt-4">
            <h2 class="text-xl font-bold text-slate-900">Similar {{ $opportunity->type }} Opportunities</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($relatedOpportunities as $rel)
                    <a href="{{ route('opportunities-mahadiat.show', $rel->id) }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition block space-y-3">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">
                            {{ $rel->type }}
                        </span>
                        <h4 class="text-sm font-bold text-slate-900 line-clamp-2 hover:text-indigo-600 transition">
                            {{ $rel->title }}
                        </h4>
                        <div class="text-xs text-slate-500 flex items-center justify-between pt-2 border-t border-slate-100">
                            <span>{{ $rel->country ?? 'Global' }}</span>
                            <span class="font-bold text-indigo-600">{{ $rel->funding_amount ? '$'.number_format($rel->funding_amount, 0) : 'Funded' }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
