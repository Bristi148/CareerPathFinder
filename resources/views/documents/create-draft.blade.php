@extends('layout')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Top Bar --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('documents.index') }}" class="text-sm font-semibold text-slate-500 hover:text-indigo-600 flex items-center gap-1">
            &larr; Back to Document Vault
        </a>
        <span class="text-xs font-bold px-3 py-1 rounded-full bg-purple-50 text-purple-700 border border-purple-200">
            Essay / SOP Draft Writer
        </span>
    </div>

    {{-- Editor Card --}}
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-xs space-y-6">
        
        <div class="border-b border-slate-100 pb-4">
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Draft New Statement of Purpose or Essay</h1>
            <p class="text-sm text-slate-500 mt-1">Write and iterate on your personal statement with automatic version history tracking.</p>
        </div>

        <form action="{{ route('documents.store') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="type" value="essay_draft">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Document Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Stanford SOP - AI & Robotics Focus"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Document Category *</label>
                    <select name="category" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:outline-none">
                        <option value="sop" selected>Statement of Purpose (SOP)</option>
                        <option value="resume">Resume / CV Summary</option>
                        <option value="recommendation_letter">Recommendation Letter Draft</option>
                        <option value="other">Personal Statement / Essay</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Attach to Target Application (Optional)</label>
                <select name="application_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:outline-none">
                    <option value="">-- General Vault Document (Unattached) --</option>
                    @foreach($applications as $app)
                        <option value="{{ $app->id }}">{{ $app->title }} ({{ $app->organization }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="text-xs font-semibold text-slate-700 uppercase tracking-wider">Draft Content *</label>
                    <div class="flex items-center gap-3 text-xs text-slate-400 font-medium">
                        <span id="char-count">0 characters</span>
                        <span>&middot;</span>
                        <span id="word-count" class="text-indigo-600 font-bold bg-indigo-50 px-2 py-0.5 rounded">0 words</span>
                    </div>
                </div>
                <textarea name="content" id="essay-content" rows="14" required
                          oninput="updateStats(this.value)"
                          placeholder="Begin drafting your statement of purpose or personal essay here..."
                          class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-sm text-slate-800 font-serif leading-relaxed focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Initial Version Note</label>
                <input type="text" name="change_summary" placeholder="e.g. Initial outline & background paragraph"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:bg-white focus:outline-none">
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <a href="{{ route('documents.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700">Cancel</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-6 py-2.5 rounded-xl shadow-xs transition">
                    Save Draft (v1)
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function updateStats(text) {
        document.getElementById('char-count').textContent = text.length + ' characters';
        const cleaned = text.trim();
        const words = cleaned ? cleaned.split(/\s+/).length : 0;
        document.getElementById('word-count').textContent = words + ' words';
    }
</script>
@endsection
