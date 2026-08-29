@extends('layout')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-200 pb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Career Roadmap Generator</h1>
            <p class="mt-1 text-slate-600 text-sm">
        
            </p>
        </div>
        @if(session('success'))
            <div class="mt-4 md:mt-0 bg-emerald-50 text-emerald-700 px-4 py-2 rounded-xl text-sm font-medium border border-emerald-200 shadow-sm">
                ✓ {{ session('success') }}
            </div>
        @endif
    </div>

    <!-- Career Goal & Preference Input Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                Setup Your Target Career Roadmap
            </h3>
            <span class="text-xs text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full font-semibold">Multidisciplinary Setup</span>
        </div>

        <form action="{{ route('roadmap-bristi.generate') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Target Career Goal:</label>
                <select name="career_goal" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                    @php $currentGoal = old('career_goal', $profile->career_goal ?? 'Pharmacist'); @endphp
                    
                    <optgroup label="Healthcare & Life Sciences">
                        <option value="Pharmacist" {{ $currentGoal == 'Pharmacist' ? 'selected' : '' }}>Pharmacist</option>
                        <option value="Clinical Pharmacist" {{ $currentGoal == 'Clinical Pharmacist' ? 'selected' : '' }}>Clinical Pharmacist</option>
                        <option value="Microbiologist" {{ $currentGoal == 'Microbiologist' ? 'selected' : '' }}>Microbiologist</option>
                        <option value="Biotechnologist" {{ $currentGoal == 'Biotechnologist' ? 'selected' : '' }}>Biotechnologist</option>
                        <option value="Medical Lab Technologist" {{ $currentGoal == 'Medical Lab Technologist' ? 'selected' : '' }}>Medical Lab Technologist</option>
                    </optgroup>

                    <optgroup label="Commerce, Business & Economics">
                        <option value="Economist / Economic Analyst" {{ $currentGoal == 'Economist / Economic Analyst' ? 'selected' : '' }}>Economist / Economic Analyst</option>
                        <option value="Financial Analyst" {{ $currentGoal == 'Financial Analyst' ? 'selected' : '' }}>Financial Analyst</option>
                        <option value="Investment Banker" {{ $currentGoal == 'Investment Banker' ? 'selected' : '' }}>Investment Banker</option>
                        <option value="Accountant / Auditor" {{ $currentGoal == 'Accountant / Auditor' ? 'selected' : '' }}>Accountant / Auditor</option>
                        <option value="Marketing Specialist" {{ $currentGoal == 'Marketing Specialist' ? 'selected' : '' }}>Marketing Specialist</option>
                        <option value="Business Analyst" {{ $currentGoal == 'Business Analyst' ? 'selected' : '' }}>Business Analyst</option>
                        <option value="Human Resource (HR) Manager" {{ $currentGoal == 'Human Resource (HR) Manager' ? 'selected' : '' }}>Human Resource (HR) Manager</option>
                    </optgroup>

                    <optgroup label="Engineering & CSE">
                        <option value="Software Engineer" {{ $currentGoal == 'Software Engineer' ? 'selected' : '' }}>Software Engineer</option>
                        <option value="ML / AI Engineer" {{ $currentGoal == 'ML / AI Engineer' ? 'selected' : '' }}>ML / AI Engineer</option>
                        <option value="Data Scientist" {{ $currentGoal == 'Data Scientist' ? 'selected' : '' }}>Data Scientist</option>
                        <option value="Data Analyst" {{ $currentGoal == 'Data Analyst' ? 'selected' : '' }}>Data Analyst</option>
                        <option value="Cybersecurity Analyst" {{ $currentGoal == 'Cybersecurity Analyst' ? 'selected' : '' }}>Cybersecurity Analyst</option>
                        <option value="Full Stack Developer" {{ $currentGoal == 'Full Stack Developer' ? 'selected' : '' }}>Full Stack Developer</option>
                        <option value="DevOps & Cloud Engineer" {{ $currentGoal == 'DevOps & Cloud Engineer' ? 'selected' : '' }}>DevOps & Cloud Engineer</option>
                    </optgroup>

                    <optgroup label="Arts, Humanities & Social Sciences">
                        <option value="Graphic Designer / Creative Director" {{ $currentGoal == 'Graphic Designer / Creative Director' ? 'selected' : '' }}>Graphic Designer / Creative Director</option>
                        <option value="Content Writer / Journalist" {{ $currentGoal == 'Content Writer / Journalist' ? 'selected' : '' }}>Content Writer / Journalist</option>
                        <option value="UI/UX & Product Designer" {{ $currentGoal == 'UI/UX & Product Designer' ? 'selected' : '' }}>UI/UX & Product Designer</option>
                        <option value="Psychologist / Counselor" {{ $currentGoal == 'Psychologist / Counselor' ? 'selected' : '' }}>Psychologist / Counselor</option>
                        <option value="Lawyer / Legal Advisor" {{ $currentGoal == 'Lawyer / Legal Advisor' ? 'selected' : '' }}>Lawyer / Legal Advisor</option>
                        <option value="Teacher / Academic Educator" {{ $currentGoal == 'Teacher / Academic Educator' ? 'selected' : '' }}>Teacher / Academic Educator</option>
                    </optgroup>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Target Position / Track:</label>
                <select name="target_position" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                    @foreach(['Job', 'Higher Studies', 'Scholarship', 'Internship', 'Research Opportunity', 'Competition'] as $pos)
                        <option value="{{ $pos }}" {{ old('target_position', $targetPosition ?? '') == $pos ? 'selected' : '' }}>{{ $pos }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button 
                    type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl text-sm shadow-md transition-all flex items-center justify-center gap-2"
                >
                    Generate Career Roadmap
                </button>
            </div>
        </form>
    </div>

    <!-- Progress Overview Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-2xl p-6 text-white shadow-md flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2">
            <span class="text-xs font-bold uppercase tracking-widest text-indigo-300">Career Action Plan Progress</span>
            <h3 class="text-2xl font-black">{{ $completedSteps }} of {{ $totalSteps }} Milestones Completed</h3>
            <p class="text-xs text-slate-300">
                Target Profession: <strong class="text-indigo-200">{{ $profile->career_goal ?? 'Not Set' }}</strong> | Track: <strong class="text-indigo-200">{{ $targetPosition }}</strong>
            </p>
            <div class="w-full md:w-80 bg-white/20 rounded-full h-3 overflow-hidden mt-2">
                <div class="bg-gradient-to-r from-indigo-400 to-emerald-400 h-3 rounded-full transition-all duration-700" style="width: {{ $progressPercent }}%"></div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-3xl font-black text-indigo-400 font-mono">{{ $progressPercent }}%</span>
        </div>
    </div>

    <!-- 6-PHASE MILESTONE TIMELINE -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
        <h3 class="text-xl font-bold text-slate-900 border-b border-slate-100 pb-4">
            6-Phase Career Execution Journey for {{ $profile->career_goal }} ({{ $targetPosition }} Track)
        </h3>

        @if($steps->isEmpty())
            <div class="text-center py-12 space-y-3">
                <h4 class="text-base font-semibold text-slate-800">No Roadmap Steps Generated Yet</h4>
                <p class="text-slate-500 text-xs max-w-md mx-auto">
                    Select your career goal above and click "Generate Career Roadmap" to build your personalized 6-phase journey.
                </p>
            </div>
        @else
            <div class="space-y-6">
                @foreach($steps as $step)
                    @php
                        $isCompleted = ($step->status === 'completed');
                        $typeClass = match(strtolower($step->type)) {
                            'course' => 'bg-indigo-100 text-indigo-800',
                            'internship' => 'bg-emerald-100 text-emerald-800',
                            'competition' => 'bg-amber-100 text-amber-800',
                            'scholarship' => 'bg-purple-100 text-purple-800',
                            default => 'bg-slate-100 text-slate-800',
                        };
                    @endphp

                    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4 hover:border-indigo-300 transition-all {{ $isCompleted ? 'bg-slate-50 opacity-85' : '' }}">
                        <!-- Header & Actions -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-slate-900 text-white font-mono">
                                        Step #{{ $step->step_order }}
                                    </span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ $typeClass }}">
                                        {{ $step->type }}
                                    </span>
                                    <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full border border-indigo-100">
                                        {{ $step->phase }}
                                    </span>
                                </div>
                                <h4 class="text-base font-bold text-slate-900 pt-1 {{ $isCompleted ? 'line-through text-slate-500' : '' }}">
                                    {{ $step->step_title }}
                                </h4>
                            </div>

                            <form action="{{ route('roadmap-bristi.toggle', $step->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button 
                                    type="submit"
                                    class="px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition-all border {{ $isCompleted ? 'bg-slate-200 text-slate-700 border-slate-300 hover:bg-slate-300' : 'bg-emerald-600 text-white border-emerald-600 hover:bg-emerald-700' }}"
                                >
                                    {{ $isCompleted ? '✓ Completed' : 'Mark Completed' }}
                                </button>
                            </form>
                        </div>

                        <!-- Curated YouTube Course & Tutorial List -->
                        @if(!empty($step->recommended_courses))
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-2 text-xs">
                                <span class="font-bold text-slate-800">
                                    Recommended Courses & Video Tutorials:
                                </span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($step->recommended_courses as $crs)
                                        <a href="{{ $crs['url'] }}" target="_blank" class="inline-flex items-center gap-1.5 bg-slate-900 hover:bg-black text-white px-3 py-1.5 rounded-lg font-semibold text-xs shadow-sm transition-colors">
                                            <span>Watch {{ $crs['name'] }}</span> &rarr;
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Manual Step Add Card -->
    <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-6">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">+ Add Custom Milestone Step</p>
        <form method="POST" action="{{ route('roadmap-bristi.addStep') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            @csrf
            <select name="type" class="rounded-xl border border-slate-300 px-4 py-2 text-sm bg-white">
                <option value="Course">Course</option>
                <option value="Internship">Internship</option>
                <option value="Competition">Competition</option>
                <option value="Scholarship">Scholarship</option>
            </select>
            <input type="text" name="title" placeholder="Step title (e.g. Complete Financial Valuation Masterclass)" required class="rounded-xl border border-slate-300 px-4 py-2 text-sm bg-white">
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-4 py-2 rounded-xl">
                Add Step
            </button>
        </form>
    </div>

</div>
@endsection
