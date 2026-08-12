@extends('layout')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Breadcrumb Header -->
    <nav class="flex items-center text-sm text-slate-500 gap-2">
        <a href="{{ route('opportunities-mahadiat.index') }}" class="hover:text-indigo-600 transition font-medium">Opportunities</a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('opportunities-mahadiat.show', $opportunity->id) }}" class="hover:text-indigo-600 transition font-medium truncate max-w-xs">{{ $opportunity->title }}</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-800 font-semibold">Eligibility Audit</span>
    </nav>

    <!-- Opportunity Header Summary Box -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 mb-2 inline-block">
                {{ $opportunity->type }}
            </span>
            <h1 class="text-xl font-bold text-slate-900">
                {{ $opportunity->title }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Target Field: <strong class="text-slate-700">{{ $opportunity->required_field ?? 'Any Discipline' }}</strong> • 
                Location: <strong class="text-slate-700">{{ $opportunity->country ?? 'Global' }}</strong>
            </p>
        </div>

        <a href="{{ route('opportunities-mahadiat.show', $opportunity->id) }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
            View Opportunity Specs
        </a>
    </div>

    <!-- Main Eligibility Audit Status Banner -->
    <div class="rounded-3xl border p-6 sm:p-8 shadow-md space-y-6 {{ $bannerBg }}">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-bold uppercase tracking-wider opacity-75">Automated Profile Audit</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight flex items-center gap-3">
                    Overall Status:
                    <span class="px-4 py-1.5 rounded-full text-base font-extrabold border shadow-sm {{ $badgeBg }}">
                        {{ $overallStatus }}
                    </span>
                </h2>
            </div>

            <!-- Audit Percentage Badge -->
            <div class="text-right">
                <span class="text-3xl font-black">{{ $percentage }}%</span>
                <span class="block text-xs font-medium opacity-80">Requirements Passed</span>
            </div>
        </div>

        <!-- Visual Progress Bar -->
        <div class="space-y-2">
            <div class="flex justify-between text-xs font-semibold opacity-90">
                <span>Passed {{ $passedCount }} of {{ $totalRules }} evaluation criteria</span>
                <span>{{ $percentage }}% Compliant</span>
            </div>
            <div class="w-full bg-black/10 rounded-full h-3 overflow-hidden p-0.5">
                <div class="{{ $progressBg }} h-2 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
            </div>
        </div>

        <!-- Description Message -->
        <p class="text-sm font-medium leading-relaxed">
            @if($overallStatus === 'Eligible')
                🎉 <strong>Congratulations!</strong> Your logged profile attributes satisfy all mandatory eligibility criteria for this opportunity.
            @elseif($overallStatus === 'Partially Eligible')
                ⚠️ <strong>You satisfy most requirements!</strong> Review the flagged criteria below to see missing qualifications or profile updates needed.
            @else
                ❌ <strong>Eligibility gap detected.</strong> Your current profile data does not meet the minimum requirements for this listing.
            @endif
        </p>
    </div>

    <!-- Detailed Requirements Breakdown Cards -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
        <h3 class="text-lg font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
            <span>Criteria Breakdown Audit</span>
            <span class="text-xs text-slate-500 font-normal">Cross-referenced against your profile</span>
        </h3>

        <div class="space-y-4">
            @foreach($rules as $rule)
                @php
                    if ($rule['status'] === 'pass') {
                        $cardBg = 'bg-emerald-50/50 border-emerald-200';
                        $statusBadge = 'bg-emerald-100 text-emerald-800 border-emerald-300';
                        $statusText = '✓ Passed';
                    } elseif ($rule['status'] === 'warning') {
                        $cardBg = 'bg-amber-50/50 border-amber-200';
                        $statusBadge = 'bg-amber-100 text-amber-800 border-amber-300';
                        $statusText = '⚠️ Needs Attention';
                    } else {
                        $cardBg = 'bg-rose-50/50 border-rose-200';
                        $statusBadge = 'bg-rose-100 text-rose-800 border-rose-300';
                        $statusText = '✕ Failed Requirement';
                    }
                @endphp

                <div class="rounded-xl border p-5 space-y-3 {{ $cardBg }} transition">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h4 class="text-sm font-bold text-slate-900">
                            {{ $rule['name'] }}
                        </h4>
                        <span class="px-3 py-0.5 rounded-full text-xs font-bold border {{ $statusBadge }}">
                            {{ $statusText }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs pt-1">
                        <div class="bg-white/80 rounded-lg p-2.5 border border-slate-200/60">
                            <span class="text-slate-400 font-medium block uppercase tracking-wider text-[10px]">Listing Requirement</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">{{ $rule['required'] }}</span>
                        </div>

                        <div class="bg-white/80 rounded-lg p-2.5 border border-slate-200/60">
                            <span class="text-slate-400 font-medium block uppercase tracking-wider text-[10px]">Your Profile Status</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">{{ $rule['user_status'] }}</span>
                        </div>
                    </div>

                    <p class="text-xs text-slate-600 font-medium pt-1">
                        {{ $rule['message'] }}
                    </p>
                </div>
            @endforeach
        </div>

        <!-- Next Actions & Guidance -->
        <div class="pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('profile.edit') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition inline-flex items-center gap-1.5">
                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Update Profile & Education Data
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('opportunities-mahadiat.show', $opportunity->id) }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Back to Listing
                </a>

                @if($overallStatus !== 'Ineligible')
                    <button onclick="alert('Application logged for Opportunity ID {{ $opportunity->id }}!')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs px-5 py-2.5 rounded-xl transition shadow-sm inline-flex items-center gap-1.5">
                        Proceed to Apply
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
