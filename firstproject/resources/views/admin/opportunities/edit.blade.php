@extends('layout')
@section('content')

<div class="mb-6">
    <a href="{{ route('admin.opportunities.index') }}" class="text-sm font-semibold text-slate-500 hover:text-indigo-600 transition flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Admin Panel
    </a>
</div>

<div class="max-w-3xl mx-auto bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Edit Opportunity</h1>

    <form method="POST" action="{{ route('admin.opportunities.update', $opportunity->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Title</label>
                <input type="text" name="title" required value="{{ $opportunity->title }}"
                       class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Opportunity Type</label>
                <select name="type" required class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
                    <option value="Scholarship" {{ $opportunity->type == 'Scholarship' ? 'selected' : '' }}>Scholarship</option>
                    <option value="Internship" {{ $opportunity->type == 'Internship' ? 'selected' : '' }}>Internship</option>
                    <option value="Fellowship" {{ $opportunity->type == 'Fellowship' ? 'selected' : '' }}>Fellowship</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Geo Region</label>
                <select name="geo_region_id" required class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
                    @foreach($geoRegions as $region)
                        <option value="{{ $region->id }}" {{ $opportunity->geo_region_id == $region->id ? 'selected' : '' }}>
                            {{ $region->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Country</label>
                <input type="text" name="country" value="{{ $opportunity->country }}"
                       class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Funding Amount ($)</label>
                <input type="number" name="funding_amount" step="0.01" value="{{ $opportunity->funding_amount }}"
                       class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Deadline</label>
                <input type="date" name="deadline" value="{{ $opportunity->deadline ? $opportunity->deadline->format('Y-m-d') : '' }}"
                       class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Minimum GPA Requirement</label>
                <input type="number" name="min_gpa" step="0.01" max="4.00" value="{{ $opportunity->min_gpa }}"
                       class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Required Field of Study</label>
                <input type="text" name="required_field" value="{{ $opportunity->required_field }}"
                       class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
            </div>
        </div>

        <!-- Intelligence Report details block (Feature 16) -->
        <div class="border-t border-slate-100 pt-6 space-y-4">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"/>
                </svg>
                Intelligence Report (Feature 16)
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Acceptance Rate (%)</label>
                    <input type="number" name="acceptance_rate" step="0.01" min="0" max="100" 
                           value="{{ $opportunity->report ? $opportunity->report->acceptance_rate : '' }}"
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Average GPA of Awardees</label>
                    <input type="number" name="avg_gpa" step="0.01" min="0" max="4" 
                           value="{{ $opportunity->report ? $opportunity->report->avg_gpa : '' }}"
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Common Essay Prompts</label>
                <textarea name="common_essay_prompts" rows="3"
                          class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl p-4 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">{{ $opportunity->report ? $opportunity->report->common_essay_prompts : '' }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Interview Experiences</label>
                <textarea name="interview_experiences" rows="3"
                          class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl p-4 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150">{{ $opportunity->report ? $opportunity->report->interview_experiences : '' }}</textarea>
            </div>
        </div>

        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm py-3 rounded-xl transition duration-150 shadow-sm shadow-indigo-600/10">
            Update Opportunity
        </button>
    </form>
</div>

@endsection
