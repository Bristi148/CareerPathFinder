@extends('layout')

@section('content')
@php
    $activeVer = $document->active_version;
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Breadcrumb & Top Bar --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('documents.index') }}" class="text-sm font-semibold text-slate-500 hover:text-indigo-600 flex items-center gap-1">
            &larr; Back to Document Vault
        </a>
        
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold px-3 py-1 rounded-full border
                {{ $document->category === 'resume' ? 'bg-indigo-50 text-indigo-700 border-indigo-200' :
                   ($document->category === 'sop' ? 'bg-purple-50 text-purple-700 border-purple-200' :
                   ($document->category === 'recommendation_letter' ? 'bg-amber-50 text-amber-700 border-amber-200' :
                   ($document->category === 'transcript' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                   'bg-slate-100 text-slate-700 border-slate-200'))) }}">
                {{ $document->category_label }}
            </span>
            <span class="text-xs font-extrabold px-2.5 py-1 rounded-lg bg-indigo-600 text-white">
                Active: v{{ $activeVer ? $activeVer->version_number : 1 }}
            </span>
        </div>
    </div>

    {{-- Document Header Banner --}}
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $document->title }}</h1>
                @if($document->application)
                    <p class="text-sm font-semibold text-indigo-600 flex items-center gap-1.5 pt-1">
                        <span>🎯 Attached to:</span>
                        <a href="{{ route('progress-assistant.show', $document->application) }}" class="hover:underline">{{ $document->application->title }}</a>
                    </p>
                @else
                    <p class="text-xs text-slate-400 pt-1">General Vault Document (Unattached)</p>
                @endif
            </div>

            <div class="flex items-center gap-2">
                <form action="{{ route('documents.destroy', $document) }}" method="POST" onsubmit="return confirm('Permanently delete this document and all versions?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-3 py-2 rounded-xl transition">
                        Delete Document
                    </button>
                </form>
            </div>
        </div>

        {{-- Meta Badges --}}
        <div class="flex flex-wrap gap-4 mt-6 pt-4 border-t border-slate-100 text-xs text-slate-500 font-medium">
            <div><span class="text-slate-400">Total Versions:</span> <strong class="text-slate-800">{{ $document->versions->count() }}</strong></div>
            <div><span class="text-slate-400">Current Length/Size:</span> <strong class="text-slate-800">{{ $activeVer ? $activeVer->formatted_size : 'N/A' }}</strong></div>
            <div><span class="text-slate-400">Last Revised:</span> <strong class="text-slate-800">{{ $activeVer ? $activeVer->created_at->format('M j, Y g:i A') : 'N/A' }}</strong></div>
        </div>
    </div>

    {{-- Main Split View: Active Content on Left, Version History & Actions on Right --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- Active Content Column (7 cols) --}}
        <div class="lg:col-span-7 space-y-6">

            {{-- Essay Draft Content View --}}
            @if($document->type === 'essay_draft')
                <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-base">📝</span>
                            <h2 class="text-base font-bold text-slate-900">Active Draft Text (v{{ $activeVer->version_number }})</h2>
                        </div>
                        <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">
                            {{ $activeVer->word_count }} words
                        </span>
                    </div>

                    <div class="prose prose-slate max-w-none text-sm text-slate-700 leading-relaxed font-serif whitespace-pre-line bg-slate-50/70 p-6 rounded-2xl border border-slate-100">
                        {{ $activeVer->content }}
                    </div>

                    @if($activeVer->change_summary)
                        <div class="text-xs text-slate-500 bg-slate-50 rounded-xl p-3 border border-slate-200/80 flex items-start gap-2">
                            <span class="font-bold text-slate-700">v{{ $activeVer->version_number }} Note:</span>
                            <span>{{ $activeVer->change_summary }}</span>
                        </div>
                    @endif
                </div>

                {{-- Write Revision Box --}}
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <span>✍️</span>
                            <span>Save New Revision (v{{ $document->versions->max('version_number') + 1 }})</span>
                        </h2>
                        <span id="live-word-count" class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">
                            {{ $activeVer->word_count }} words
                        </span>
                    </div>

                    <form action="{{ route('documents.updateDraft', $document) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Draft Content</label>
                            <textarea name="content" id="draft-textarea" rows="10" required
                                      oninput="updateWordCount(this.value)"
                                      class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-sm text-slate-800 font-serif leading-relaxed focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ $activeVer->content }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Revision / Change Summary *</label>
                            <input type="text" name="change_summary" required
                                   placeholder="e.g. Revised conclusion paragraph based on Prof. Smith's feedback"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-xs transition">
                                Save as Version {{ $document->versions->max('version_number') + 1 }}
                            </button>
                        </div>
                    </form>
                </div>

            @else
                {{-- File Document View --}}
                <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-xs space-y-5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <span>📄</span>
                            <span>Active File Version (v{{ $activeVer->version_number }})</span>
                        </h2>
                        <span class="text-xs font-bold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-md">
                            {{ $activeVer->formatted_size }}
                        </span>
                    </div>

                    <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-6 flex flex-col items-center justify-center text-center space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl font-bold">
                            📄
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900">{{ $activeVer->file_name ?: 'document.pdf' }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">Uploaded {{ $activeVer->created_at->format('M j, Y g:i A') }}</p>
                        </div>
                        @if($activeVer->file_path)
                            <a href="{{ asset('storage/' . $activeVer->file_path) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                <span>Download / View File</span>
                            </a>
                        @endif
                    </div>

                    {{-- Upload New File Version Form --}}
                    <div class="pt-4 border-t border-slate-100">
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Upload Updated Version (v{{ $document->versions->max('version_number') + 1 }})</h3>
                        <form action="{{ route('documents.uploadVersion', $document) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div>
                                <input type="file" name="file" required
                                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>
                            <div>
                                <input type="text" name="change_summary" required placeholder="Reason for new version (e.g. Updated with summer GPA)"
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800">
                            </div>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-xs transition">
                                Upload Version {{ $document->versions->max('version_number') + 1 }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

        </div>

        {{-- Version History Column (5 cols) --}}
        <div class="lg:col-span-5 space-y-4">
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs">
                
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">🕒</span>
                        <h2 class="text-base font-bold text-slate-900">Version History</h2>
                    </div>
                    <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full">
                        {{ $document->versions->count() }} Total
                    </span>
                </div>

                <div class="space-y-4">
                    @foreach($document->versions as $ver)
                        @php
                            $isActive = ($activeVer && $activeVer->id === $ver->id);
                        @endphp
                        <div class="rounded-2xl border p-4 transition {{ $isActive ? 'border-indigo-300 bg-indigo-50/40 ring-1 ring-indigo-200' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                            
                            {{-- Version Header --}}
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-lg {{ $isActive ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700' }}">
                                        v{{ $ver->version_number }}
                                    </span>
                                    @if($isActive)
                                        <span class="text-[10px] font-bold text-indigo-700 uppercase tracking-wider bg-indigo-100/80 px-2 py-0.5 rounded-md">Active</span>
                                    @endif
                                </div>
                                <span class="text-[11px] text-slate-400">{{ $ver->created_at->format('M j, Y g:i A') }}</span>
                            </div>

                            {{-- Summary & Size --}}
                            <p class="text-xs font-semibold text-slate-800 leading-snug">{{ $ver->change_summary ?: 'Version saved' }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $ver->formatted_size }}</p>

                            {{-- Actions --}}
                            <div class="flex items-center justify-between pt-3 mt-2 border-t border-slate-100 text-xs">
                                
                                {{-- Preview toggle for drafts --}}
                                @if($document->type === 'essay_draft' && $ver->content)
                                    <button type="button" onclick="toggleVerPreview({{ $ver->id }})"
                                            class="font-semibold text-slate-500 hover:text-indigo-600 flex items-center gap-1">
                                        <span id="preview-text-{{ $ver->id }}">Preview Draft</span>
                                    </button>
                                @elseif($ver->file_path)
                                    <a href="{{ asset('storage/' . $ver->file_path) }}" target="_blank" class="font-semibold text-indigo-600 hover:underline">
                                        Download v{{ $ver->version_number }}
                                    </a>
                                @else
                                    <span></span>
                                @endif

                                {{-- Revert button (if not already active) --}}
                                @if(!$isActive)
                                    <form action="{{ route('documents.revertVersion', [$document, $ver]) }}" method="POST"
                                          onsubmit="return confirm('Revert to Version {{ $ver->version_number }}?');">
                                        @csrf
                                        <button type="submit" class="text-xs font-bold text-amber-700 hover:text-amber-900 bg-amber-50 hover:bg-amber-100 border border-amber-200 px-3 py-1 rounded-lg transition flex items-center gap-1">
                                            <span>↺ Revert to v{{ $ver->version_number }}</span>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            {{-- Collapsible Draft Text Preview --}}
                            @if($document->type === 'essay_draft' && $ver->content)
                                <div id="ver-preview-{{ $ver->id }}" class="hidden mt-3 pt-3 border-t border-slate-100 text-xs text-slate-600 font-serif leading-relaxed bg-slate-50 p-3 rounded-xl max-h-48 overflow-y-auto custom-scrollbar whitespace-pre-line">
                                    {{ $ver->content }}
                                </div>
                            @endif

                        </div>
                    @endforeach
                </div>

            </div>
        </div>

    </div>

</div>

<script>
    function updateWordCount(text) {
        const cleaned = text.trim();
        const words = cleaned ? cleaned.split(/\s+/).length : 0;
        document.getElementById('live-word-count').textContent = words + ' words';
    }

    function toggleVerPreview(verId) {
        const el = document.getElementById('ver-preview-' + verId);
        const label = document.getElementById('preview-text-' + verId);
        if (el.classList.contains('hidden')) {
            el.classList.remove('hidden');
            label.textContent = 'Hide Preview';
        } else {
            el.classList.add('hidden');
            label.textContent = 'Preview Draft';
        }
    }
</script>
@endsection
