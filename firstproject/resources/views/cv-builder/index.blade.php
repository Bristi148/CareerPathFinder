@extends('layout')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8" x-data="{ activeTab: 'builder' }">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-200 pb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Smart CV Builder & Parser</h1>
            <p class="mt-1 text-slate-600 text-sm">
                Create a high-impact, ATS-friendly CV by auto-filling your profile or parsing raw resume text.
            </p>
        </div>
        @if(session('success'))
            <div class="mt-4 md:mt-0 bg-emerald-50 text-emerald-700 px-4 py-2 rounded-xl text-sm font-medium border border-emerald-200 shadow-sm">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <!-- Mode Selector Tabs -->
    <div class="flex items-center gap-4 border-b border-slate-200 pb-1">
        <button 
            @click="activeTab = 'builder'"
            :class="activeTab === 'builder' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
            class="pb-3 border-b-2 text-sm font-medium transition-colors flex items-center gap-2"
        >
            <span>📝</span> Convenient CV Builder
        </button>
        <button 
            @click="activeTab = 'parser'"
            :class="activeTab === 'parser' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
            class="pb-3 border-b-2 text-sm font-medium transition-colors flex items-center gap-2"
        >
            <span>✨</span> Raw Text CV Parser
        </button>
    </div>

    <!-- TAB 1: CONVENIENT CV BUILDER -->
    <div x-show="activeTab === 'builder'" class="space-y-6">

        @php
            $parsed = session('parsedData', []);
            $val = function($key) use ($defaults, $parsed) {
                return old($key, $parsed[$key] ?? $defaults[$key] ?? '');
            };
        @endphp

        <form action="{{ route('cv-builder.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Section 1: Contact Info -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span>👤</span> Contact & Professional Links
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Full Name</label>
                        <input type="text" name="full_name" value="{{ $val('full_name') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ $val('email') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Portfolio & Links (GitHub, LinkedIn, Portfolio)</label>
                        <input type="text" name="links" value="{{ $val('links') }}" placeholder="e.g. https://linkedin.com/in/username, https://github.com/username" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                    </div>
                </div>
            </div>

            <!-- Section 2: Summary & Skills -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span>🎯</span> Summary & Technical Skills
                </h3>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Professional Summary</label>
                    <textarea name="summary" rows="3" required class="w-full rounded-xl border border-slate-300 p-3 text-sm focus:ring-2 focus:ring-indigo-600 outline-none" placeholder="Brief 2-3 sentence overview of your background and goals...">{{ $val('summary') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Technical Skills (comma-separated)</label>
                    <input type="text" name="skills" value="{{ $val('skills') }}" required placeholder="e.g. Python, Laravel, SQL, React, Git, Tailwind CSS" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 outline-none">
                </div>
            </div>

            <!-- Section 3: Education & Experience -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span>🎓</span> Education & Work Experience
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Education Details (one per line)</label>
                        <textarea name="education" rows="4" required class="w-full rounded-xl border border-slate-300 p-3 text-sm focus:ring-2 focus:ring-indigo-600 outline-none" placeholder="e.g. B.Sc. in Computer Science - BRAC University (GPA: 3.80)">{{ $val('education') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Work / Internship Experience (one per line)</label>
                        <textarea name="experience" rows="4" class="w-full rounded-xl border border-slate-300 p-3 text-sm focus:ring-2 focus:ring-indigo-600 outline-none" placeholder="e.g. Software Engineer Intern at Tech Corp (2025)">{{ $val('experience') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 4: Projects & Certifications -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span>🚀</span> Key Projects & Certifications
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Key Projects (one per line)</label>
                        <textarea name="projects" rows="3" class="w-full rounded-xl border border-slate-300 p-3 text-sm focus:ring-2 focus:ring-indigo-600 outline-none" placeholder="e.g. Career Pathfinder Web App - Laravel & Tailwind">{{ $val('projects') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Certifications & Training (one per line)</label>
                        <textarea name="certifications" rows="3" class="w-full rounded-xl border border-slate-300 p-3 text-sm focus:ring-2 focus:ring-indigo-600 outline-none" placeholder="e.g. AWS Certified Cloud Practitioner">{{ $val('certifications') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Action Button -->
            <div class="flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-8 py-3.5 rounded-xl shadow-lg transition-all text-sm flex items-center gap-2">
                    <span>📄</span> Generate & Preview ATS CV
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 2: RAW TEXT CV PARSER -->
    <div x-show="activeTab === 'parser'" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Instant CV Text Parser</h3>
            <p class="text-xs text-slate-500 mt-1">
                Paste your raw resume text or LinkedIn bio below. Our parser will automatically extract your contact info, skills, education, and experience directly into structured fields!
            </p>
        </div>

        <form action="{{ route('cv-builder.parseText') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <textarea 
                    name="raw_cv_text" 
                    rows="10" 
                    required 
                    placeholder="Paste your unformatted CV text, LinkedIn profile text, or bio here..."
                    class="w-full rounded-xl border border-slate-300 p-4 text-sm font-mono text-slate-800 focus:ring-2 focus:ring-indigo-600 outline-none"
                ></textarea>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-slate-900 hover:bg-black text-white font-bold px-6 py-3 rounded-xl shadow-md text-sm transition-all flex items-center gap-2">
                    <span>⚡</span> Parse & Auto-Fill Fields
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
