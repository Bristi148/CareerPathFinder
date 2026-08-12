@extends('layout')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Complete Your Student Profile</h1>
            <p class="mt-1 text-slate-600 text-sm">
                Provide rich academic and professional details to maximize your AI matching eligibility for scholarships and internships.
            </p>
        </div>
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
            <span>&larr;</span> Back to Dashboard
        </a>
    </div>

    <!-- Profile Completion Status Banner -->
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-2xl p-6 text-white shadow-md flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2 text-center md:text-left">
            <span class="text-xs font-bold uppercase tracking-widest text-indigo-300">Profile Strength Status</span>
            <h2 class="text-2xl font-black">Your Profile is {{ $profile->completion_percent }}% Complete</h2>
            <p class="text-xs text-slate-300 max-w-xl">
                Completing your career goal, education, skills, and work experience enables accurate AI analysis and automated CV building.
            </p>
        </div>
        <div class="w-full md:w-64 bg-white/10 p-4 rounded-xl border border-white/15 space-y-2">
            <div class="flex justify-between text-xs font-semibold">
                <span>Progress</span>
                <span class="text-indigo-300">{{ $profile->completion_percent }}%</span>
            </div>
            <div class="w-full bg-white/20 rounded-full h-3 overflow-hidden">
                <div class="bg-indigo-400 h-3 rounded-full transition-all duration-500" style="width: {{ $profile->completion_percent }}%"></div>
            </div>
        </div>
    </div>

    <!-- Status Alerts -->
    @if (session('status'))
        <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl p-4 text-sm font-medium shadow-sm">
            ✓ {{ session('status') }}
        </div>
    @endif

    <!-- SECTION 1: Future Plan & Career Goal -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <span>🎯</span> Career Goal & Language Proficiency
            </h2>
            <span class="text-xs text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full font-semibold">Step 1</span>
        </div>
        <p class="text-xs text-slate-500">Define your primary career target to customize your personalized career roadmap and AI profile analyzer.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Target Career Goal</label>
                    <input type="text" name="career_goal" value="{{ old('career_goal', $profile->career_goal) }}"
                           placeholder="e.g. Software Engineer, Data Scientist, Fulbright Scholar"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Language Proficiency</label>
                    <input type="text" name="language_proficiency" value="{{ old('language_proficiency', $profile->language_proficiency) }}"
                           placeholder="e.g. English (IELTS 7.5), Native Bengali, German (B1)"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 outline-none">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-sm transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    <!-- SECTION 2: Education Details -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <span>🎓</span> Academic Background & Education
            </h2>
            <span class="text-xs text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full font-semibold">Step 2</span>
        </div>

        <!-- Logged Education List -->
        <div class="space-y-3">
            @forelse($profile->educations as $edu)
                <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-200 rounded-xl">
                    <div class="space-y-1">
                        <h4 class="font-bold text-slate-900 text-sm">{{ $edu->institution }}</h4>
                        <p class="text-xs text-slate-600">{{ $edu->degree ?: 'Degree not specified' }}</p>
                        @if($edu->start_date || $edu->end_date)
                            <p class="text-xs text-slate-400">
                                📅 {{ $edu->start_date ? date('M Y', strtotime($edu->start_date)) : '' }} 
                                {{ ($edu->start_date && $edu->end_date) ? '-' : '' }} 
                                {{ $edu->end_date ? date('M Y', strtotime($edu->end_date)) : 'Present' }}
                            </p>
                        @endif
                    </div>
                    @if($edu->gpa)
                        <span class="text-xs font-extrabold bg-blue-100 text-blue-800 px-3 py-1.5 rounded-full">
                            GPA {{ number_format($edu->gpa, 2) }}
                        </span>
                    @endif
                </div>
            @empty
                <div class="p-4 bg-slate-50 border border-dashed border-slate-200 rounded-xl text-center text-xs text-slate-400 italic">
                    No education entries added yet. Add your degree below to enable GPA evaluation.
                </div>
            @endforelse
        </div>

        <!-- Add Education Form -->
        <form method="POST" action="{{ route('profile.addEducation') }}" class="bg-slate-50/70 border border-slate-200 rounded-xl p-4 space-y-3">
            @csrf
            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">+ Add New Education</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                <input type="text" name="institution" required placeholder="Institution (e.g. BRAC University)"
                       class="col-span-1 sm:col-span-2 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                <input type="text" name="degree" placeholder="Degree (e.g. BSc in Computer Science)"
                       class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                <input type="number" step="0.01" min="0" max="4" name="gpa" placeholder="CGPA / GPA (e.g. 3.80)"
                       class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                <input type="date" name="start_date" placeholder="Start Date"
                       class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-600 focus:ring-2 focus:ring-indigo-600 outline-none">
                <input type="date" name="end_date" placeholder="End Date"
                       class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-600 focus:ring-2 focus:ring-indigo-600 outline-none">
            </div>
            <div class="flex justify-end pt-1">
                <button type="submit"
                        class="bg-slate-900 hover:bg-black text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow transition">
                    + Save Education
                </button>
            </div>
        </form>
    </div>

    <!-- SECTION 3: Technical & Core Skills -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <span>⚡</span> Technical & Core Skills
            </h2>
            <span class="text-xs text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full font-semibold">Step 3</span>
        </div>

        <!-- Logged Skills Badges -->
        <div class="flex flex-wrap gap-2">
            @forelse($profile->skills as $skill)
                <span class="text-sm bg-indigo-50 text-indigo-800 font-semibold px-3.5 py-1.5 rounded-full border border-indigo-100 flex items-center gap-1.5">
                    {{ $skill->name }}
                    <span class="text-xs font-normal text-indigo-500 bg-white px-2 py-0.5 rounded-full border border-indigo-100">
                        {{ $skill->level ?: 'Intermediate' }}
                    </span>
                </span>
            @empty
                <p class="text-xs text-slate-400 italic">No skills added yet. Add programming languages, frameworks, or domain skills below.</p>
            @endforelse
        </div>

        <!-- Add Skill Form -->
        <form method="POST" action="{{ route('profile.addSkill') }}" class="bg-slate-50/70 border border-slate-200 rounded-xl p-4 space-y-3">
            @csrf
            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">+ Add New Skill</h4>
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="name" required placeholder="Skill Name (e.g. Python, Laravel, SQL, React)"
                       class="flex-1 rounded-xl border border-slate-300 px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                <select name="level" class="rounded-xl border border-slate-300 px-4 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate" selected>Intermediate</option>
                    <option value="Advanced">Advanced</option>
                    <option value="Expert">Expert</option>
                </select>
                <button type="submit"
                        class="bg-slate-900 hover:bg-black text-white text-xs font-bold px-5 py-2 rounded-xl shadow transition whitespace-nowrap">
                    + Add Skill
                </button>
            </div>
        </form>
    </div>

    <!-- SECTION 4: Work & Internship Experience -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <span>💼</span> Work & Internship Experience
            </h2>
            <span class="text-xs text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full font-semibold">Step 4</span>
        </div>

        <!-- Logged Work Experiences -->
        <div class="space-y-3">
            @forelse($profile->workExperiences as $we)
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-1">
                    <h4 class="font-bold text-slate-900 text-sm">{{ $we->role ?: 'Role Not Specified' }}</h4>
                    <p class="text-xs text-slate-600 font-medium">{{ $we->company }}</p>
                    @if($we->start_date || $we->end_date)
                        <p class="text-xs text-slate-400">
                            📅 {{ $we->start_date ? date('M Y', strtotime($we->start_date)) : '' }} 
                            {{ ($we->start_date && $we->end_date) ? '-' : '' }} 
                            {{ $we->end_date ? date('M Y', strtotime($we->end_date)) : 'Present' }}
                        </p>
                    @endif
                </div>
            @empty
                <div class="p-4 bg-slate-50 border border-dashed border-slate-200 rounded-xl text-center text-xs text-slate-400 italic">
                    No work or internship experiences added yet.
                </div>
            @endforelse
        </div>

        <!-- Add Work Experience Form -->
        <form method="POST" action="{{ route('profile.addWorkExperience') }}" class="bg-slate-50/70 border border-slate-200 rounded-xl p-4 space-y-3">
            @csrf
            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">+ Add Work Experience / Internship</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input type="text" name="company" required placeholder="Company / Organization Name"
                       class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                <input type="text" name="role" placeholder="Role (e.g. Software Engineer Intern)"
                       class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                <input type="date" name="start_date" placeholder="Start Date"
                       class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-600 focus:ring-2 focus:ring-indigo-600 outline-none">
                <input type="date" name="end_date" placeholder="End Date"
                       class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-600 focus:ring-2 focus:ring-indigo-600 outline-none">
            </div>
            <div class="flex justify-end pt-1">
                <button type="submit"
                        class="bg-slate-900 hover:bg-black text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow transition">
                    + Save Work Experience
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
