@extends('layout')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-200 pb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                <span>🎙️</span> AI Interviewer Chatbot
            </h1>
            <p class="mt-1 text-slate-600 text-sm">
                Practice real-time role-tailored technical, behavioral, and HR interviews for ANY field (BBA, Microbiology, Pharmacy, Tech, Finance, etc.).
            </p>
        </div>
        @if(session('success'))
            <div class="mt-4 md:mt-0 bg-emerald-50 text-emerald-700 px-4 py-2 rounded-xl text-sm font-medium border border-emerald-200 shadow-sm">
                ✓ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mt-4 md:mt-0 bg-rose-50 text-rose-700 px-4 py-2 rounded-xl text-sm font-medium border border-rose-200 shadow-sm">
                ⚠️ {{ session('error') }}
            </div>
        @endif
    </div>

    @if(!$sessionData)
        <!-- STATE A: INTERVIEW SETUP FORM (Free-text input for ANY role) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <span>⚙️</span> Setup Your AI Practice Interview
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Type ANY target job role or career track (BBA, Microbiology, Pharmacy, Software Engineer, Quality Assurance, etc.).
                    </p>
                </div>
                <span class="text-xs font-semibold bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full border border-indigo-100">
                    CV Auto-Linked
                </span>
            </div>

            <form action="{{ route('interview-bristi.start') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Target Job Role / Position:</label>
                        <input 
                            type="text" 
                            name="role" 
                            value="{{ old('role', $profile->career_goal ?? 'Software Engineer') }}" 
                            required 
                            placeholder="e.g. Microbiologist, Pharmacist, Financial Analyst, BBA Executive, Software Engineer" 
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-600 outline-none"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Difficulty Level:</label>
                        <select name="difficulty" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                            <option value="Entry Level / Graduate">Entry Level / Graduate</option>
                            <option value="Mid Level" selected>Mid Level (1-3 yrs experience)</option>
                            <option value="Senior Level">Senior / Lead Level</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Number of Questions:</label>
                        <select name="question_count" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm bg-white focus:ring-2 focus:ring-indigo-600 outline-none">
                            <option value="3">3 Questions (Quick Practice)</option>
                            <option value="5" selected>5 Questions (Standard Round)</option>
                        </select>
                    </div>
                </div>

                @if($profile && $profile->skills->isNotEmpty())
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2 text-xs">
                        <h4 class="font-bold text-slate-800 flex items-center gap-1.5">
                            <span>🛠️</span> Tailoring Questions to Your Profile Skills:
                        </h4>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($profile->skills as $sk)
                                <span class="bg-white border border-slate-200 text-slate-700 px-2.5 py-1 rounded-md font-medium">{{ $sk->name }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex justify-end pt-2">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-8 py-3.5 rounded-xl text-sm shadow-md transition-all flex items-center gap-2">
                        <span>🎙️</span> Start AI Practice Interview
                    </button>
                </div>
            </form>
        </div>

    @elseif($sessionData['status'] === 'in_progress')
        <!-- STATE B: LIVE TURN-BY-TURN CHATBOT INTERFACE -->
        @php
            $currentIndex = $sessionData['current_index'];
            $totalQ = $sessionData['total_questions'];
            $currentQuestion = $sessionData['questions'][$currentIndex];
            $progressPercent = round(($currentIndex / $totalQ) * 100);
        @endphp

        <div class="space-y-6">

            <!-- Top Session Header -->
            <div class="bg-slate-900 text-white p-6 rounded-2xl shadow-md flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="space-y-1">
                    <span class="text-xs font-bold uppercase tracking-widest text-indigo-400">Mock Interview Session</span>
                    <h3 class="text-2xl font-bold">{{ $sessionData['role'] }}</h3>
                    <p class="text-xs text-slate-300">Difficulty: <strong>{{ $sessionData['difficulty'] }}</strong></p>
                </div>

                <div class="w-full sm:w-auto flex items-center gap-4">
                    <div class="text-right">
                        <span class="text-xl font-bold text-indigo-400">Question {{ $currentIndex + 1 }} of {{ $totalQ }}</span>
                        <div class="w-36 bg-slate-800 rounded-full h-2 mt-1">
                            <div class="bg-indigo-500 h-2 rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%"></div>
                        </div>
                    </div>
                    <form action="{{ route('interview-bristi.reset') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold px-3 py-2 rounded-xl transition-all">
                            Cancel Session
                        </button>
                    </form>
                </div>
            </div>

            <!-- Previous Transcript Messages -->
            @if(!empty($sessionData['transcript']))
                <div class="space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Completed Turns & AI Rubric Feedback</h4>
                    @foreach($sessionData['transcript'] as $item)
                        <div class="space-y-3 p-4 bg-slate-50 border border-slate-200 rounded-2xl text-xs">
                            <!-- AI Question -->
                            <div class="flex items-start gap-3">
                                <span class="w-7 h-7 rounded-full bg-indigo-600 text-white font-bold flex items-center justify-center text-xs shrink-0">AI</span>
                                <div class="bg-indigo-50 p-3 rounded-2xl border border-indigo-100 text-indigo-950 font-medium">
                                    <span class="font-bold text-indigo-700 block mb-1">#{{ $item['step_number'] }} [{{ $item['question_type'] }} Question]:</span>
                                    {{ $item['question_text'] }}
                                </div>
                            </div>

                            <!-- Candidate Answer -->
                            <div class="flex items-start justify-end gap-3">
                                <div class="bg-white p-3 rounded-2xl border border-slate-200 text-slate-800 max-w-2xl">
                                    <span class="font-bold text-slate-500 block mb-1">Your Answer:</span>
                                    {{ $item['user_answer'] }}
                                </div>
                                <span class="w-7 h-7 rounded-full bg-slate-800 text-white font-bold flex items-center justify-center text-xs shrink-0">You</span>
                            </div>

                            <!-- Instant Rubric Evaluation Box -->
                            <div class="p-3 bg-emerald-50/70 border border-emerald-200 rounded-xl space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-emerald-950">AI Answer Score: {{ $item['scores']['average'] }}%</span>
                                    <div class="flex gap-2 text-[10px]">
                                        <span class="bg-white px-2 py-0.5 rounded border border-emerald-200 font-semibold text-emerald-900">Relevance: {{ $item['scores']['relevance'] }}%</span>
                                        <span class="bg-white px-2 py-0.5 rounded border border-emerald-200 font-semibold text-emerald-900">Clarity: {{ $item['scores']['clarity'] }}%</span>
                                        <span class="bg-white px-2 py-0.5 rounded border border-emerald-200 font-semibold text-emerald-900">Completeness: {{ $item['scores']['completeness'] }}%</span>
                                        <span class="bg-white px-2 py-0.5 rounded border border-emerald-200 font-semibold text-emerald-900">Confidence: {{ $item['scores']['confidence'] }}%</span>
                                    </div>
                                </div>
                                <p class="text-emerald-900">💡 <strong>Feedback:</strong> {{ $item['feedback'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- CURRENT ACTIVE QUESTION CHAT CARD -->
            <div class="bg-white rounded-2xl border-2 border-indigo-500 p-6 shadow-lg space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-indigo-100 text-indigo-800">
                        {{ $currentQuestion['type'] }} Question
                    </span>
                    <span class="text-xs text-slate-400 font-mono">Question {{ $currentIndex + 1 }} / {{ $totalQ }}</span>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-600 text-white font-black flex items-center justify-center text-sm shadow shrink-0">
                        AI
                    </div>
                    <div class="space-y-2">
                        <h4 class="text-lg font-bold text-slate-900 leading-snug">
                            "{{ $currentQuestion['text'] }}"
                        </h4>
                        <p class="text-xs text-slate-500">
                            Speak or type your response naturally. Focus on clear concepts, practical scenarios, and professional confidence.
                        </p>
                    </div>
                </div>

                <form action="{{ route('interview-bristi.answer') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Your Answer:</label>
                        <textarea 
                            name="answer" 
                            rows="5" 
                            required 
                            placeholder="Type your structured response here... (Aim for at least 3-4 sentences detailing core concepts or STAR technique experience)"
                            class="w-full rounded-xl border border-slate-300 p-4 text-sm focus:ring-2 focus:ring-indigo-600 outline-none"
                        ></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <span class="text-xs text-slate-400">Pressing submit will trigger instant AI rubric evaluation</span>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-3 rounded-xl text-sm shadow-md transition-all flex items-center gap-2">
                            <span>💬</span> Submit Answer & Next Question
                        </button>
                    </div>
                </form>
            </div>

        </div>

    @elseif($sessionData['status'] === 'completed')
        <!-- STATE C: FINAL PERFORMANCE & REPORT CARD -->
        @php
            $report = $sessionData['overall_report'];
            $score = $report['overall_score'];
        @endphp

        <div class="space-y-8">

            <!-- Hero Overall Score Banner -->
            <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-2xl p-6 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="space-y-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-indigo-300">Mock Interview Complete</span>
                    <h2 class="text-3xl font-black">{{ $sessionData['role'] }} Interview Report</h2>
                    <p class="text-xs text-slate-300 max-w-xl leading-relaxed">
                        {{ $report['recommendation'] }}
                    </p>
                </div>
                <div class="flex flex-col items-center justify-center">
                    <div class="w-28 h-28 rounded-full border-4 border-white/20 flex items-center justify-center font-black text-4xl {{ $score >= 80 ? 'bg-emerald-500' : ($score >= 65 ? 'bg-amber-500' : 'bg-rose-500') }}">
                        {{ $score }}%
                    </div>
                    <span class="text-xs text-slate-400 mt-2">Overall Interview Score</span>
                </div>
            </div>

            <!-- Strengths vs Practice Topics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
                <!-- Strengths -->
                <div class="bg-emerald-50/80 border border-emerald-200 p-5 rounded-2xl space-y-3">
                    <h4 class="font-bold text-emerald-950 text-sm flex items-center gap-2">
                        <span>✓</span> Key Interview Strengths
                    </h4>
                    <ul class="space-y-2 text-emerald-900">
                        @foreach($report['strengths'] as $st)
                            <li class="flex items-start gap-2 bg-white p-2.5 rounded-xl border border-emerald-100">
                                <span class="text-emerald-600 font-bold">▪</span>
                                <span>{{ $st }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Recommended Practice Topics -->
                <div class="bg-indigo-50/80 border border-indigo-200 p-5 rounded-2xl space-y-3">
                    <h4 class="font-bold text-indigo-950 text-sm flex items-center gap-2">
                        <span>🎯</span> Topics to Practice More
                    </h4>
                    <ul class="space-y-2 text-indigo-900">
                        @foreach($report['practice_topics'] as $tp)
                            <li class="flex items-start gap-2 bg-white p-2.5 rounded-xl border border-indigo-100">
                                <span class="text-indigo-600 font-bold">▪</span>
                                <span>{{ $tp }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Full Question-by-Question Review -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
                <h3 class="text-xl font-bold text-slate-900 border-b border-slate-100 pb-4">
                    Full Question-by-Question Review & Model Answers
                </h3>

                <div class="space-y-6">
                    @foreach($sessionData['transcript'] as $item)
                        <div class="p-5 rounded-2xl border border-slate-200 space-y-4 bg-slate-50/50 text-xs">
                            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                                <span class="font-bold text-slate-900 text-sm">
                                    Question #{{ $item['step_number'] }} ({{ $item['question_type'] }})
                                </span>
                                <span class="font-black text-sm {{ $item['scores']['average'] >= 80 ? 'text-emerald-600' : 'text-amber-600' }}">
                                    Score: {{ $item['scores']['average'] }}%
                                </span>
                            </div>

                            <div class="space-y-1">
                                <p class="font-bold text-slate-700">AI Question:</p>
                                <p class="text-slate-900 font-medium">"{{ $item['question_text'] }}"</p>
                            </div>

                            <div class="space-y-1 bg-white p-3 rounded-xl border border-slate-200">
                                <p class="font-bold text-slate-500">Your Answer:</p>
                                <p class="text-slate-800">{{ $item['user_answer'] }}</p>
                            </div>

                            <div class="space-y-1 bg-indigo-50 p-3.5 rounded-xl border border-indigo-100 text-indigo-900">
                                <p class="font-bold text-indigo-950">💡 Model Answer Key & Guidance:</p>
                                <p class="text-indigo-800 leading-relaxed">{{ $item['model_answer'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Start Another Interview Reset Button -->
            <div class="flex justify-center pt-4">
                <form action="{{ route('interview-bristi.reset') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-8 py-3.5 rounded-xl text-sm shadow-md transition-all flex items-center gap-2">
                        <span>🔄</span> Start Another AI Practice Interview
                    </button>
                </form>
            </div>

        </div>

    @endif

</div>
@endsection
