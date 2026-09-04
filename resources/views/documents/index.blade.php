@extends('layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                <span class="p-2.5 bg-indigo-600 text-white rounded-xl shadow-md">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </span>
                Document Vault
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Store all application documents — resumes, SOPs, recommendation letters, and transcripts — with version tracking.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="document.getElementById('uploadDocModal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl text-sm font-semibold text-white hover:bg-indigo-700 transition shadow-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                Upload Document
            </button>
        </div>
    </div>

    <!-- Category Stats -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Files</div>
            <div class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">📄 Resumes / CVs</div>
            <div class="mt-1 text-2xl font-bold text-indigo-600">{{ $stats['resumes'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">✍️ SOPs & Essays</div>
            <div class="mt-1 text-2xl font-bold text-purple-600">{{ $stats['sops'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">✉️ Letters of Rec</div>
            <div class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['lors'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">🎓 Transcripts</div>
            <div class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['transcripts'] }}</div>
        </div>
    </div>

    <!-- Filter by Application -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs mb-8 flex items-center justify-between">
        <form method="GET" action="{{ route('documents.index') }}" class="flex items-center gap-3 w-full max-w-md">
            <label for="app_filter" class="text-xs font-semibold text-slate-500 whitespace-nowrap">Filter by Application:</label>
            <select id="app_filter" name="application_id" onchange="this.form.submit()" class="text-xs font-semibold rounded-xl border-slate-300 bg-slate-50 text-slate-700 py-1.5 pl-3 pr-8 w-full focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">All Applications ({{ $documents->count() }} documents)</option>
                @foreach($applications as $app)
                    <option value="{{ $app->id }}" {{ $selectedApp == $app->id ? 'selected' : '' }}>
                        {{ $app->opportunity->title }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Document List -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="divide-y divide-slate-100">
            @forelse($documents as $doc)
                <div class="p-6 hover:bg-slate-50/50 transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-indigo-50 text-indigo-600 rounded-2xl flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-bold text-slate-900 text-base">{{ $doc->name }}</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 border border-indigo-200">
                                    v{{ $doc->version_number }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">
                                Linked Application: <span class="font-semibold text-slate-700">{{ $doc->application->opportunity->title }}</span>
                            </p>
                            <p class="text-[11px] text-slate-400 mt-0.5">
                                Path: <span class="font-mono text-slate-500">{{ $doc->file_path }}</span> &middot; Updated: {{ $doc->updated_at?->diffForHumans() ?? 'Recently' }}
                            </p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-3">
                        <form method="POST" action="{{ route('documents.uploadVersion', $doc) }}" enctype="multipart/form-data" class="flex items-center gap-2">
                            @csrf
                            <label class="cursor-pointer px-3 py-1.5 bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 text-xs font-semibold rounded-xl border border-slate-200 transition">
                                <span>+ New Version (v{{ $doc->version_number + 1 }})</span>
                                <input type="file" name="file" class="hidden" onchange="this.form.submit()">
                            </label>
                        </form>

                        <form method="POST" action="{{ route('documents.destroy', $doc) }}" onsubmit="return confirm('Delete this document?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-500 hover:text-rose-700 font-semibold px-3 py-1.5 rounded-lg hover:bg-rose-50 transition">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-sm text-slate-500 font-medium">
                    No documents uploaded in vault yet.
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Upload Document Modal -->
<div id="uploadDocModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                📄 Add Document to Vault
            </h3>
            <button onclick="document.getElementById('uploadDocModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label for="application_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Target Application</label>
                <select id="application_id" name="application_id" required class="w-full text-sm rounded-xl border-slate-300 bg-slate-50 p-2.5 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Select Application --</option>
                    @foreach($applications as $app)
                        <option value="{{ $app->id }}">{{ $app->opportunity->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="doc_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Document Name / Type</label>
                <input type="text" id="doc_name" name="name" required placeholder="e.g. Statement of Purpose (SOP) Draft"
                       class="w-full text-sm rounded-xl border-slate-300 bg-slate-50 p-2.5 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label for="file_input" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Upload File (Optional)</label>
                <input type="file" id="file_input" name="file" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('uploadDocModal').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    Save Document
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
