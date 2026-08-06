@extends('layout')
@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Edit Profile</h1>
    <a href="{{ route('dashboard') }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
        &larr; Back to Dashboard
    </a>
</div>

<div class="bg-indigo-50 border border-indigo-100 rounded-xl px-4 py-3 mb-6 text-sm text-indigo-700">
    Completion: <span class="font-semibold">{{ $profile->completion_percent }}%</span>
</div>

{{-- Future plan (career goal) --}}
<div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6 shadow-sm">
    <h2 class="text-lg font-semibold text-slate-800 mb-1">Your Future Plan</h2>
    <p class="text-sm text-slate-500 mb-4">Tell us where you're headed — this drives your recommendations and roadmap.</p>

    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Career Goal</label>
            <input type="text" name="career_goal" value="{{ $profile->career_goal }}"
                   placeholder="e.g. Become a Machine Learning Engineer at a research lab"
                   class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Academic Level</label>
                <input type="text" name="academic_level" value="{{ $profile->academic_level }}"
                       placeholder="e.g. Undergraduate, Master's, PhD"
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Field of Study</label>
                <input type="text" name="field_of_study" value="{{ $profile->field_of_study }}"
                       placeholder="e.g. Computer Science, Economics"
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nationality</label>
                <input type="text" name="nationality" value="{{ $profile->nationality }}"
                       placeholder="e.g. Bangladeshi"
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Career Interests</label>
                <input type="text" name="career_interests" value="{{ $profile->career_interests }}"
                       placeholder="e.g. AI, research, product design"
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Language Proficiency</label>
            <input type="text" name="language_proficiency" value="{{ $profile->language_proficiency }}"
                   placeholder="e.g. IELTS 7.5, Native Bengali, Conversational Japanese"
                   class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
        </div>
        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition">
            Save
        </button>
    </form>
</div>

{{-- Education --}}
<div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6 shadow-sm">
    <h2 class="text-lg font-semibold text-slate-800 mb-4">Education</h2>

    @forelse($profile->educations as $edu)
        <div class="flex items-center justify-between py-3 border-b border-slate-100 last:border-0">
            <div>
                <p class="font-medium text-slate-800">{{ $edu->institution }}</p>
                <p class="text-sm text-slate-500">{{ $edu->degree ?: 'No degree specified' }}</p>
            </div>
            @if($edu->gpa)
                <span class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full">GPA {{ $edu->gpa }}</span>
            @endif
        </div>
    @empty
        <p class="text-sm text-slate-400 italic mb-2">No education added yet.</p>
    @endforelse

    <form method="POST" action="{{ route('profile.addEducation') }}" class="grid grid-cols-2 gap-3 mt-4">
        @csrf
        <input type="text" name="institution" required placeholder="Institution"
               class="col-span-2 rounded-lg border border-slate-300 px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        <input type="text" name="degree" placeholder="Degree (e.g. BSc Computer Science)"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        <input type="number" step="0.01" min="0" max="4" name="gpa" placeholder="GPA"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        <button type="submit"
                class="col-span-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
            + Add Education
        </button>
    </form>
</div>

{{-- Skills --}}
<div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6 shadow-sm">
    <h2 class="text-lg font-semibold text-slate-800 mb-4">Skills</h2>

    <div class="flex flex-wrap gap-2 mb-4">
        @forelse($profile->skills as $skill)
            <span class="text-sm bg-indigo-50 text-indigo-700 font-medium px-3 py-1.5 rounded-full">
                {{ $skill->name }} <span class="text-indigo-400">&middot; {{ $skill->level }}</span>
            </span>
        @empty
            <p class="text-sm text-slate-400 italic">No skills added yet.</p>
        @endforelse
    </div>

    <form method="POST" action="{{ route('profile.addSkill') }}" class="flex gap-3">
        @csrf
        <input type="text" name="name" required placeholder="Skill name"
               class="flex-1 rounded-lg border border-slate-300 px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        <select name="level" class="rounded-lg border border-slate-300 px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            <option>Beginner</option>
            <option>Intermediate</option>
            <option>Advanced</option>
        </select>
        <button type="submit"
                class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-4 py-2 rounded-lg transition whitespace-nowrap">
            + Add
        </button>
    </form>
</div>

{{-- Work Experience --}}
<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <h2 class="text-lg font-semibold text-slate-800 mb-4">Work Experience</h2>

    @forelse($profile->workExperiences as $we)
        <div class="py-3 border-b border-slate-100 last:border-0">
            <p class="font-medium text-slate-800">{{ $we->role ?: 'Role not specified' }}</p>
            <p class="text-sm text-slate-500">{{ $we->company }}</p>
        </div>
    @empty
        <p class="text-sm text-slate-400 italic mb-2">No work experience added yet.</p>
    @endforelse

    <form method="POST" action="{{ route('profile.addWorkExperience') }}" class="grid grid-cols-2 gap-3 mt-4">
        @csrf
        <input type="text" name="company" required placeholder="Company"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        <input type="text" name="role" placeholder="Role"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        <button type="submit"
                class="col-span-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
            + Add Work Experience
        </button>
    </form>
</div>

@endsection
