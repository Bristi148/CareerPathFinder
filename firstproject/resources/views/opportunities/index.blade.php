@extends('layout')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-2xl p-8 text-white shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-indigo-100 text-sm font-semibold uppercase tracking-[0.2em]">Career Opportunities</p>
                <h1 class="text-3xl font-bold mt-2">Opportunity Library</h1>
                <p class="text-indigo-100 mt-3 max-w-2xl">Search scholarships, internships, jobs, fellowships, grants, competitions, and training programs from one place.</p>
            </div>
            <div class="rounded-2xl bg-white/15 px-4 py-3 text-sm backdrop-blur">
                <p class="font-semibold">{{ $opportunities->total() }} opportunities available</p>
                <p class="text-indigo-100">Browse by category or search by keyword</p>
            </div>
        </div>
    </div>

    @auth
        <div class="rounded-2xl border border-indigo-200 bg-indigo-50 p-4 text-sm text-indigo-700 shadow-sm">
            <p class="font-semibold">Smart recommendations are active for your profile.</p>
            <p class="mt-1">We use your academic level, field of study, skills, career interests, and nationality to rank opportunities.</p>
        </div>
    @endauth

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold text-slate-800">Geo-Map Explorer</h2>
                <p class="text-sm text-slate-500 mt-1">Explore opportunities by country and compare regions at a glance.</p>
            </div>
            <div class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-semibold text-indigo-700">
                {{ $countryCounts->count() }} countries represented
            </div>
        </div>

        <div class="mt-5 grid gap-4 lg:grid-cols-[1.3fr_0.7fr]">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-700 mb-3">Popular regions</p>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach($regions as $region)
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-sm font-semibold text-slate-800">{{ $region['name'] }}</p>
                            <p class="mt-2 text-xs text-slate-500">{{ implode(', ', $region['countries']) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-700 mb-3">Countries with opportunities</p>
                <div class="space-y-2">
                    @foreach($countryCounts as $countryCount)
                        <a href="{{ request()->fullUrlWithQuery(['country' => $countryCount->country]) }}" class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 hover:border-indigo-300 hover:text-indigo-700">
                            <span>{{ $countryCount->country }}</span>
                            <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700">{{ $countryCount->count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <form method="GET" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm space-y-4">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div>
                <label for="search" class="block text-sm font-medium text-slate-700 mb-2">Search</label>
                <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Try “grant”, “remote”, or “design”" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label for="country" class="block text-sm font-medium text-slate-700 mb-2">Country</label>
                <input type="text" id="country" name="country" value="{{ $filters['country'] ?? '' }}" placeholder="e.g. USA, UK" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label for="type" class="block text-sm font-medium text-slate-700 mb-2">Opportunity type</label>
                <select id="type" name="type" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none">
                    <option value="">All types</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ ($filters['type'] ?? $selectedType) === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="funding_amount_min" class="block text-sm font-medium text-slate-700 mb-2">Funding amount min</label>
                <input type="number" id="funding_amount_min" name="funding_amount_min" min="0" value="{{ $filters['funding_amount_min'] ?? '' }}" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label for="required_field" class="block text-sm font-medium text-slate-700 mb-2">Required field</label>
                <input type="text" id="required_field" name="required_field" value="{{ $filters['required_field'] ?? '' }}" placeholder="e.g. Computer Science" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label for="min_gpa" class="block text-sm font-medium text-slate-700 mb-2">GPA requirement</label>
                <input type="number" step="0.01" id="min_gpa" name="min_gpa" value="{{ $filters['min_gpa'] ?? '' }}" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label for="deadline_before" class="block text-sm font-medium text-slate-700 mb-2">Deadline before</label>
                <input type="date" id="deadline_before" name="deadline_before" value="{{ $filters['deadline_before'] ?? '' }}" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label for="organization_type" class="block text-sm font-medium text-slate-700 mb-2">Organization type</label>
                <select id="organization_type" name="organization_type" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none">
                    <option value="">Any</option>
                    <option value="Foundation" {{ ($filters['organization_type'] ?? '') === 'Foundation' ? 'selected' : '' }}>Foundation</option>
                    <option value="Company" {{ ($filters['organization_type'] ?? '') === 'Company' ? 'selected' : '' }}>Company</option>
                    <option value="University" {{ ($filters['organization_type'] ?? '') === 'University' ? 'selected' : '' }}>University</option>
                    <option value="NGO" {{ ($filters['organization_type'] ?? '') === 'NGO' ? 'selected' : '' }}>NGO</option>
                </select>
            </div>
            <div>
                <label for="work_mode" class="block text-sm font-medium text-slate-700 mb-2">Work mode</label>
                <select id="work_mode" name="work_mode" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none">
                    <option value="">Any</option>
                    <option value="Remote" {{ ($filters['work_mode'] ?? '') === 'Remote' ? 'selected' : '' }}>Remote</option>
                    <option value="On-site" {{ ($filters['work_mode'] ?? '') === 'On-site' ? 'selected' : '' }}>On-site</option>
                    <option value="Hybrid" {{ ($filters['work_mode'] ?? '') === 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                </select>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-slate-500">Combine several filters at once to quickly narrow the list.</p>
            <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700 transition">Apply filters</button>
        </div>
    </form>

    @if($opportunities->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-8 text-center text-sm text-slate-500">
            No opportunities found. Try broadening your search or clearing the filters.
        </div>
    @else
        <div class="grid gap-4 md:grid-cols-2">
            @foreach($opportunities as $opportunity)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-600">{{ $opportunity->type }}</p>
                            <h2 class="mt-2 text-lg font-semibold text-slate-800">{{ $opportunity->title }}</h2>
                        </div>
                        <div class="text-right">
                            @auth
                                @php($eligibility = $opportunity->eligibility ?? null)
                                @if($eligibility)
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                                        @if($eligibility['status'] === 'Qualify') bg-emerald-100 text-emerald-700
                                        @elseif($eligibility['status'] === 'Partially qualify') bg-amber-100 text-amber-700
                                        @else bg-rose-100 text-rose-700 @endif">
                                        {{ $eligibility['status'] }}
                                    </span>
                                @endif
                                <span class="mt-2 block rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">Match score: {{ isset($opportunity->recommendation_score) ? $opportunity->recommendation_score : 'n/a' }}</span>
                            @endauth
                            <span class="mt-2 block rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">{{ $opportunity->location ?: 'Anywhere' }}</span>
                        </div>
                    </div>

                    <p class="mt-3 text-sm text-slate-600">{{ $opportunity->organization }}</p>
                    <p class="mt-3 text-sm text-slate-600 leading-6">{{ $opportunity->description }}</p>

                    @auth
                        @php($eligibility = $opportunity->eligibility ?? null)
                        @if($eligibility)
                            <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-600">
                                <p class="font-semibold text-slate-700">Why:</p>
                                <ul class="mt-2 list-disc list-inside space-y-1">
                                    @foreach($eligibility['reasons'] as $reason)
                                        <li>{{ $reason }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endauth

                    <div class="mt-4 flex items-center justify-between text-sm text-slate-500">
                        <span>Deadline: {{ $opportunity->deadline ? $opportunity->deadline->format('M d, Y') : 'Open' }}</span>
                        @if($opportunity->link)
                            <a href="{{ $opportunity->link }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-indigo-600 hover:text-indigo-700">View details →</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $opportunities->links() }}
        </div>
    @endif
</div>
@endsection
