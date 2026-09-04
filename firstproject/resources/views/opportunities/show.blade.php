@extends('layout')
@section('content')

<div class="mb-6">
    <a href="{{ route('opportunities.index') }}" class="text-sm font-semibold text-slate-500 hover:text-indigo-600 transition flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Opportunities
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column: Opportunity Info & Status -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Main details -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center gap-2 mb-3">
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                    {{ $opportunity->type }}
                </span>
                @if($opportunity->geoRegion)
                    <span class="text-xs font-medium text-slate-500">
                        {{ $opportunity->geoRegion->name }}
                    </span>
                @endif
            </div>

            <h1 class="text-2xl font-bold text-slate-900 leading-snug">{{ $opportunity->title }}</h1>
            
            <div class="grid grid-cols-2 gap-6 mt-6 border-t border-slate-100 pt-6">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase">Country</span>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $opportunity->country ?: 'N/A' }}</p>
                </div>
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase">Funding Amount</span>
                    <p class="font-semibold text-slate-800 mt-0.5">${{ $opportunity->funding_amount ? number_format($opportunity->funding_amount, 2) : 'N/A' }}</p>
                </div>
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase">Minimum GPA</span>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $opportunity->min_gpa ?: 'N/A' }} / 4.00</p>
                </div>
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase">Application Deadline</span>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $opportunity->deadline ? $opportunity->deadline->format('M d, Y') : 'N/A' }}</p>
                </div>
                <div class="col-span-2">
                    <span class="text-xs font-bold text-slate-400 uppercase">Required Field</span>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $opportunity->required_field ?: 'Any field' }}</p>
                </div>
            </div>
        </div>

        <!-- Intelligence Report (Feature 16) -->
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-indigo-600 px-6 py-4 flex items-center justify-between text-white">
                <h2 class="text-lg font-bold flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"/>
                    </svg>
                    Opportunity Intelligence Report
                </h2>
                @if($isUnlocked)
                    <span class="text-xs font-semibold bg-emerald-500/20 text-emerald-100 px-3 py-1 rounded-full border border-emerald-500/30 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Unlocked
                    </span>
                @else
                    <span class="text-xs font-semibold bg-red-500/20 text-red-100 px-3 py-1 rounded-full border border-red-500/30 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Locked
                    </span>
                @endif
            </div>

            @if($isUnlocked)
                <div class="p-6 space-y-6">
                    @if($opportunity->report)
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                                <span class="text-xs font-semibold text-slate-400 uppercase">Community Acceptance Rate</span>
                                <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $opportunity->report->acceptance_rate }}%</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                                <span class="text-xs font-semibold text-slate-400 uppercase">Average Awardee GPA</span>
                                <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $opportunity->report->avg_gpa }}</p>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-slate-800 uppercase tracking-wider mb-2">Common Essay Prompts</h3>
                            <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                                {{ $opportunity->report->common_essay_prompts ?: 'No common prompts collected yet.' }}
                            </div>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-slate-800 uppercase tracking-wider mb-2">Interview Experiences</h3>
                            <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                                {{ $opportunity->report->interview_experiences ?: 'No interview data collected yet.' }}
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-slate-400 italic text-center py-6">No report data has been compiled for this opportunity yet.</p>
                    @endif
                </div>
            @else
                <!-- Blurred Locked Section -->
                <div class="relative p-6">
                    <div class="filter blur-md select-none opacity-40 space-y-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-slate-50 rounded-xl p-4">
                                <span class="text-xs font-semibold text-slate-400 uppercase">Community Acceptance Rate</span>
                                <p class="text-3xl font-extrabold mt-1">12.5%</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-4">
                                <span class="text-xs font-semibold text-slate-400 uppercase">Average Awardee GPA</span>
                                <p class="text-3xl font-extrabold mt-1">3.88</p>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800 uppercase tracking-wider mb-2">Common Essay Prompts</h3>
                            <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 text-sm">
                                Hidden content prompts
                            </div>
                        </div>
                    </div>

                    <!-- Lock Screen Cover overlay -->
                    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-[2px] flex flex-col items-center justify-center p-6 text-center text-white">
                        <svg class="w-10 h-10 text-indigo-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <h3 class="font-bold text-lg">Report Locked</h3>
                        <p class="text-sm text-indigo-200 max-w-sm mt-1 mb-4">Users unlock this crowdsourced intelligence report by contributing their own application outcome (Awarded or Rejected).</p>
                        
                        <!-- Mini Submit Outcome Form -->
                        <form method="POST" action="{{ route('opportunities.submitOutcome', $opportunity->id) }}" class="flex items-center gap-2">
                            @csrf
                            <select name="status" class="text-slate-800 text-sm font-semibold bg-white rounded-xl px-4 py-2 border-0 outline-none">
                                <option value="">Select Outcome</option>
                                <option value="Awarded">I was Awarded</option>
                                <option value="Rejected">I was Rejected</option>
                            </select>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-4 py-2 rounded-xl transition">
                                Unlock Now
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        <!-- Success Stories and Peer Reviews (Feature 17) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-6">
            <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                </svg>
                Success Stories & Peer Reviews
            </h2>

            <div class="space-y-4">
                @forelse($opportunity->successStories as $story)
                    <div class="border border-slate-100 rounded-xl p-4 bg-slate-50/50">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-slate-700">{{ $story->user->name }}</span>
                            <span class="text-xs text-slate-400">{{ $story->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $story->content }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 italic text-center py-4">No success stories shared yet. Be the first!</p>
                @endforelse
            </div>

            <!-- Submit story form -->
            <form method="POST" action="{{ route('opportunities.submitSuccessStory', $opportunity->id) }}" class="border-t border-slate-100 pt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Share Your Journey / Advice</label>
                    <textarea name="content" rows="4" required
                              placeholder="Write about what worked for you, recommendations for essays, what you wish you knew, or interview tips..."
                              class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl p-4 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150"></textarea>
                </div>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition">
                    Publish Success Story
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Quick Status Update Tracker -->
    <div class="space-y-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-6">
            <h2 class="text-base font-semibold text-slate-800">Your Application Status</h2>

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 text-center">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Current Status</span>
                <span class="text-lg font-bold text-slate-800 mt-1 block">
                    {{ $application ? $application->status : 'Not Tracking' }}
                </span>
            </div>

            <form method="POST" action="{{ route('opportunities.submitOutcome', $opportunity->id) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Change Status</label>
                    <select name="status" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
                        <option value="Interested" {{ ($application && $application->status == 'Interested') ? 'selected' : '' }}>Interested</option>
                        <option value="Applied" {{ ($application && $application->status == 'Applied') ? 'selected' : '' }}>Applied</option>
                        <option value="Under Review" {{ ($application && $application->status == 'Under Review') ? 'selected' : '' }}>Under Review</option>
                        <option value="Interview" {{ ($application && $application->status == 'Interview') ? 'selected' : '' }}>Interview</option>
                        <option value="Awarded" {{ ($application && $application->status == 'Awarded') ? 'selected' : '' }}>Awarded</option>
                        <option value="Rejected" {{ ($application && $application->status == 'Rejected') ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-semibold text-sm py-2.5 rounded-xl transition duration-150">
                    Update Tracker Status
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
