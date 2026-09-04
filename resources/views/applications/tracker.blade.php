@extends('layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                <span class="p-2.5 bg-indigo-600 text-white rounded-xl shadow-md">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </span>
                Application Tracker
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                A live Kanban pipeline tracking applications through every stage — from Interested to Awarded!
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('progress-assistant.index') }}" class="inline-flex items-center px-4 py-2 bg-emerald-50 border border-emerald-200 rounded-xl text-sm font-semibold text-emerald-800 hover:bg-emerald-100 transition shadow-xs">
                <svg class="w-4 h-4 mr-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Progress Assistant
            </a>
            <a href="{{ route('deadline-planner.index') }}" class="inline-flex items-center px-4 py-2 bg-amber-50 border border-amber-200 rounded-xl text-sm font-semibold text-amber-800 hover:bg-amber-100 transition shadow-xs">
                <svg class="w-4 h-4 mr-1.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Buffer Planner
            </a>
            <button onclick="document.getElementById('newApplicationModal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl text-sm font-semibold text-white hover:bg-indigo-700 transition shadow-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                New Application
            </button>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pipeline</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Active In-Flight</div>
            <div class="mt-2 text-2xl font-bold text-indigo-600">{{ $stats['active'] }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Interviews Scheduled</div>
            <div class="mt-2 text-2xl font-bold text-amber-600">{{ $stats['interviews'] }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Offers & Awards 🎉</div>
            <div class="mt-2 text-2xl font-bold text-emerald-600">{{ $stats['awarded'] }}</div>
        </div>
    </div>

    <!-- Kanban Board Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 items-start">
        @foreach($stages as $stageKey => $stageInfo)
            @php
                $appsInStage = $grouped[$stageKey] ?? collect();
            @endphp
            <div class="bg-slate-50 rounded-2xl border border-slate-200/80 p-3 shadow-2xs flex flex-col min-h-[500px]">
                <!-- Column Header -->
                <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-200">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ match($stageKey) {
                            'Interested' => 'bg-slate-400',
                            'Applied' => 'bg-blue-500',
                            'Under Review' => 'bg-purple-500',
                            'Interview' => 'bg-amber-500',
                            'Awarded' => 'bg-emerald-500',
                            'Rejected' => 'bg-rose-500',
                            default => 'bg-slate-400'
                        } }}"></span>
                        <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">{{ $stageInfo['name'] }}</h2>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-white text-slate-700 border border-slate-200 shadow-2xs">
                        {{ $appsInStage->count() }}
                    </span>
                </div>

                <!-- Cards Column -->
                <div class="space-y-3 flex-1">
                    @forelse($appsInStage as $app)
                        @php
                            $audit = $app->readiness_audit;
                        @endphp
                        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs hover:shadow-md transition space-y-3">
                            <div>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    {{ $app->opportunity->type }}
                                </span>
                                <h3 class="font-bold text-slate-900 text-sm mt-1.5 leading-snug">
                                    {{ $app->opportunity->title }}
                                </h3>
                                @if($app->opportunity->country)
                                    <p class="text-[11px] text-slate-500 mt-0.5">🌍 {{ $app->opportunity->country }}</p>
                                @endif
                            </div>

                            <!-- Readiness Bar -->
                            <div>
                                <div class="flex justify-between text-[11px] font-semibold text-slate-600 mb-1">
                                    <span>Readiness</span>
                                    <span class="{{ $audit['percentage'] === 100 ? 'text-emerald-600' : 'text-indigo-600' }}">{{ $audit['percentage'] }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-300 {{ $audit['percentage'] === 100 ? 'bg-emerald-500' : ($audit['percentage'] >= 50 ? 'bg-indigo-500' : 'bg-amber-500') }}"
                                         style="width: {{ $audit['percentage'] }}%"></div>
                                </div>
                            </div>

                            <!-- Deadline Countdown -->
                            <div class="flex items-center justify-between text-[11px] pt-1 border-t border-slate-100">
                                <span class="text-slate-500">Deadline:</span>
                                @if($app->opportunity->days_remaining !== null)
                                    @if($app->opportunity->days_remaining > 0)
                                        <span class="font-bold text-amber-600">⏳ {{ $app->opportunity->days_remaining }}d left</span>
                                    @elseif($app->opportunity->days_remaining === 0)
                                        <span class="font-bold text-rose-600">⚠️ Due Today</span>
                                    @else
                                        <span class="text-slate-400">Passed</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">Rolling</span>
                                @endif
                            </div>

                            <!-- Stage Changer Dropdown -->
                            <form method="POST" action="{{ route('applications.updateStatus', $app) }}" class="pt-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="w-full text-[11px] font-semibold rounded-lg border-slate-200 bg-slate-50 text-slate-700 py-1 pl-2 pr-6 focus:ring-indigo-500 focus:border-indigo-500">
                                    @foreach(array_keys($stages) as $sk)
                                        <option value="{{ $sk }}" {{ $app->status === $sk ? 'selected' : '' }}>
                                            Move: {{ $stages[$sk]['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>

                            <!-- Actions -->
                            <div class="flex items-center justify-between pt-1 text-[11px]">
                                <a href="{{ route('progress-assistant.show', $app) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1">
                                    Checklist &rarr;
                                </a>
                                <form method="POST" action="{{ route('applications.destroy', $app) }}" onsubmit="return confirm('Remove application from tracker?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 font-semibold">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="h-32 border-2 border-dashed border-slate-200 rounded-xl flex items-center justify-center text-xs text-slate-400 font-medium text-center p-3">
                            No applications in {{ strtolower($stageInfo['name']) }}
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- New Application Modal -->
<div id="newApplicationModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                ➕ Track New Application
            </h3>
            <button onclick="document.getElementById('newApplicationModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="{{ route('applications.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="opportunity_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Select Opportunity</label>
                <select id="opportunity_id" name="opportunity_id" required class="w-full text-sm rounded-xl border-slate-300 bg-slate-50 p-2.5 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Choose Opportunity --</option>
                    @foreach($opportunities as $opp)
                        <option value="{{ $opp->id }}">{{ $opp->title }} ({{ $opp->type }} - {{ $opp->country ?? 'Global' }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Initial Stage</label>
                <select id="status" name="status" class="w-full text-sm rounded-xl border-slate-300 bg-slate-50 p-2.5 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="Interested">Interested</option>
                    <option value="Applied">Applied</option>
                    <option value="Under Review">Under Review</option>
                    <option value="Interview">Interview</option>
                    <option value="Awarded">Awarded</option>
                    <option value="Rejected">Rejected</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('newApplicationModal').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    Add to Pipeline
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
