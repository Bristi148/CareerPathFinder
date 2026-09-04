<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentVaultController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $selectedApp = $request->query('application_id');

        $query = Document::whereHas('application', fn($q) => $q->where('user_id', $userId))
            ->with(['application.opportunity']);

        if ($selectedApp) {
            $query->where('application_id', $selectedApp);
        }

        $documents = $query->orderBy('updated_at', 'desc')->get();
        $applications = Application::where('user_id', $userId)->with('opportunity')->orderBy('created_at', 'desc')->get();

        $stats = [
            'total' => $documents->count(),
            'resumes' => $documents->filter(fn($d) => str_contains(strtolower($d->name), 'resume') || str_contains(strtolower($d->name), 'cv'))->count(),
            'sops' => $documents->filter(fn($d) => str_contains(strtolower($d->name), 'sop') || str_contains(strtolower($d->name), 'purpose') || str_contains(strtolower($d->name), 'essay'))->count(),
            'lors' => $documents->filter(fn($d) => str_contains(strtolower($d->name), 'lor') || str_contains(strtolower($d->name), 'recommendation'))->count(),
            'transcripts' => $documents->filter(fn($d) => str_contains(strtolower($d->name), 'transcript'))->count(),
        ];

        return view('documents.index', compact('documents', 'applications', 'selectedApp', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'application_id' => ['required', 'exists:applications,id'],
            'name' => ['required', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);

        $app = Application::where('id', $validated['application_id'])->where('user_id', Auth::id())->firstOrFail();

        $filePath = 'documents/sample_document.pdf';
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('documents', 'public');
        }

        // Get next version number if document with same name exists for application
        $latestVersion = Document::where('application_id', $app->id)
            ->where('name', $validated['name'])
            ->max('version_number') ?: 0;

        $doc = Document::create([
            'application_id' => $app->id,
            'name' => $validated['name'],
            'file_path' => $filePath,
            'version_number' => $latestVersion + 1,
        ]);

        return back()->with('success', "Document \"{$doc->name}\" (v{$doc->version_number}) saved to Vault.");
    }

    public function uploadNewVersion(Request $request, Document $document)
    {
        abort_if($document->application->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'file' => ['nullable', 'file', 'max:10240'],
        ]);

        $filePath = $document->file_path;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('documents', 'public');
        }

        $newVersion = Document::create([
            'application_id' => $document->application_id,
            'name' => $document->name,
            'file_path' => $filePath,
            'version_number' => $document->version_number + 1,
        ]);

        return back()->with('success', "New Version (v{$newVersion->version_number}) uploaded for \"{$document->name}\".");
    }

    public function destroy(Document $document)
    {
        abort_if($document->application->user_id !== Auth::id(), 403);

        $document->delete();

        return back()->with('success', 'Document removed from Vault.');
    }
}
