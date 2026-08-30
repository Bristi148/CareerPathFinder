@extends('layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                <span class="p-2.5 bg-indigo-600 text-white rounded-xl shadow-md">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                </span>
                Bookmark & Collections
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Organize opportunities into custom personal folders — like Scholarships, Dream Universities, or Summer Internships.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('opportunities.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50 transition shadow-xs">
                <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Explore Opportunities
            </a>
            <button onclick="document.getElementById('newFolderModal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl text-sm font-semibold text-white hover:bg-indigo-700 transition shadow-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                New Folder
            </button>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Folders</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $collections->count() }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Saved Items</div>
            <div class="mt-2 text-2xl font-bold text-indigo-600">{{ $totalBookmarks }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pipeline Tracked</div>
            <div class="mt-2 text-2xl font-bold text-purple-600">{{ auth()->user()->applications->count() }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Active Deadlines</div>
            <div class="mt-2 text-2xl font-bold text-amber-600">
                {{ $opportunities->filter(fn($o) => $o->days_remaining !== null && $o->days_remaining >= 0)->count() }}
            </div>
        </div>
    </div>

    <!-- Filter & Sort Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Folder Filter Chips -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0">
            <a href="{{ route('bookmarks.index', ['folder' => 'all', 'sort' => $selectedSort, 'type' => $selectedType]) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition whitespace-nowrap {{ $selectedFolder === 'all' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                All Folders ({{ $totalBookmarks }})
            </a>
            @foreach($collections as $col)
                <a href="{{ route('bookmarks.index', ['folder' => $col->name, 'sort' => $selectedSort, 'type' => $selectedType]) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition whitespace-nowrap {{ $selectedFolder === $col->name ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    📁 {{ $col->name }} ({{ $col->opportunities_count }})
                </a>
            @endforeach
        </div>

        <!-- Sort Select -->
        <form method="GET" action="{{ route('bookmarks.index') }}" class="flex items-center gap-3">
            <input type="hidden" name="folder" value="{{ $selectedFolder }}">
            <input type="hidden" name="type" value="{{ $selectedType }}">
            <label for="sort" class="text-xs font-semibold text-slate-500 whitespace-nowrap">Sort By:</label>
            <select id="sort" name="sort" onchange="this.form.submit()" class="text-xs font-semibold rounded-xl border-slate-300 bg-slate-50 text-slate-700 py-1.5 pl-3 pr-8 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="deadline" {{ $selectedSort === 'deadline' ? 'selected' : '' }}>⏰ Deadline (Earliest)</option>
                <option value="funding" {{ $selectedSort === 'funding' ? 'selected' : '' }}>💰 Funding Amount (High to Low)</option>
                <option value="title" {{ $selectedSort === 'title' ? 'selected' : '' }}>🔤 Title (A - Z)</option>
                <option value="gpa" {{ $selectedSort === 'gpa' ? 'selected' : '' }}>🎓 Min GPA (Low to High)</option>
            </select>
        </form>
    </div>

    <!-- Folder Sections -->
    @if(count($folders) === 0 || $totalBookmarks === 0)
        <div class="text-center py-16 bg-white rounded-3xl border border-slate-200 shadow-xs">
            <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900">No bookmarked opportunities in this view</h3>
            <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">Explore available scholarships, fellowships, and dream universities to bookmark them into your personal folders.</p>
            <div class="mt-6 flex items-center justify-center gap-3">
                <a href="{{ route('opportunities.index') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition">
                    Browse Opportunities Catalog
                </a>
            </div>
        </div>
    @else
        <div class="space-y-10">
            @foreach($folders as $folderName => $opps)
                @php
                    $colModel = $collections->firstWhere('name', $folderName);
                @endphp
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
                    <!-- Folder Header -->
                    <div class="bg-slate-50/80 px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="p-2 bg-indigo-100 text-indigo-700 rounded-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                            </span>
                            <div>
                                <h2 class="text-base font-bold text-slate-900">{{ $folderName }}</h2>
                                <p class="text-xs text-slate-500">{{ $opps->count() }} opportunity item(s)</p>
                            </div>
                        </div>

                        @if($colModel)
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('collections.destroy', $colModel) }}" onsubmit="return confirm('Delete this folder?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-semibold px-3 py-1.5 rounded-lg hover:bg-rose-50 transition">
                                        Delete Folder
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <!-- Opportunities List -->
                    <div class="divide-y divide-slate-100">
                        @forelse($opps as $opp)
                            <div class="p-6 hover:bg-slate-50/50 transition flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                                <div class="space-y-2 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            {{ $opp->type }}
                                        </span>
                                        @if($opp->country)
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-700">
                                                🌍 {{ $opp->country }}
                                            </span>
                                        @endif
                                        @if($opp->funding_amount)
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                💰 ${{ number_format($opp->funding_amount, 2) }}
                                            </span>
                                        @endif
                                        @if($opp->min_gpa)
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-medium bg-purple-50 text-purple-700 border border-purple-200">
                                                Min GPA: {{ $opp->min_gpa }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="text-lg font-bold text-slate-900">
                                        <a href="{{ route('opportunities.show', $opp) }}" class="hover:text-indigo-600 transition">
                                            {{ $opp->title }}
                                        </a>
                                    </h3>

                                    @if($opp->required_field)
                                        <p class="text-xs text-slate-600">
                                            <span class="font-semibold text-slate-700">Target Field:</span> {{ $opp->required_field }}
                                        </p>
                                    @endif

                                    <!-- Deadline Countdown -->
                                    <div class="flex items-center gap-2 text-xs font-medium">
                                        <span class="text-slate-500">Deadline:</span>
                                        <span class="font-semibold text-slate-800">{{ $opp->deadline?->format('M d, Y') ?? 'Rolling' }}</span>
                                        @if($opp->days_remaining !== null)
                                            @if($opp->days_remaining > 0)
                                                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                    ⏳ {{ $opp->days_remaining }} days left
                                                </span>
                                            @elseif($opp->days_remaining === 0)
                                                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                    ⚠️ Due Today!
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-600">
                                                    Expired
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex flex-wrap items-center gap-2">
                                    <!-- Move to Application Tracker (Feature 12) -->
                                    <form method="POST" action="{{ route('bookmarks.moveToTracker', $opp) }}">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-1.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                            Move to Tracker
                                        </button>
                                    </form>

                                    <!-- Remove from Folder -->
                                    @if($colModel)
                                        <form method="POST" action="{{ route('collections.removeOpportunity', [$colModel, $opp]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-2 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-700 rounded-xl text-xs font-semibold transition border border-slate-200">
                                                Remove
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-xs text-slate-500 font-medium">
                                No items in this folder yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- New Folder Modal -->
<div id="newFolderModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                📁 Create Personal Folder
            </h3>
            <button onclick="document.getElementById('newFolderModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="{{ route('collections.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Folder Name</label>
                <input type="text" id="name" name="name" required placeholder="e.g. Ivy League Universities, High Priority 2026"
                       class="w-full text-sm rounded-xl border-slate-300 bg-slate-50 p-2.5 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('newFolderModal').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    Create Folder
                </button>
            </div>
        </form>
    </div>
</div>
@endsection