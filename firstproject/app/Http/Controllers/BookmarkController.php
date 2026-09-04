<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Opportunity;
use App\Models\Application;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $selectedFolder = $request->query('folder', 'all');
        $selectedSort = $request->query('sort', 'deadline');
        $selectedType = $request->query('type', 'all');

        // Auto-seed default collections if none exist for user
        $collections = Collection::where('user_id', $userId)
            ->withCount('opportunities')
            ->orderBy('name')
            ->get();

        if ($collections->isEmpty()) {
            Collection::firstOrCreate(['user_id' => $userId, 'name' => 'Saved Opportunities']);
            Collection::firstOrCreate(['user_id' => $userId, 'name' => 'Dream Universities']);
            Collection::firstOrCreate(['user_id' => $userId, 'name' => 'Scholarships']);

            $collections = Collection::where('user_id', $userId)
                ->withCount('opportunities')
                ->orderBy('name')
                ->get();
        }

        // Auto-seed default opportunity if system has 0 listings
        if (Opportunity::count() === 0) {
            Opportunity::create([
                'title' => 'Global STEM Excellence Scholarship',
                'organization' => 'Stanford University',
                'category' => 'Scholarship',
                'type' => 'Scholarship',
                'description' => 'Full tuition coverage and monthly stipend for international STEM students.',
                'min_gpa' => 3.50,
                'required_field' => 'Computer Science',
                'deadline' => now()->addMonths(3)->toDateString(),
                'funding_amount' => 45000.00,
                'country' => 'United States',
                'location' => 'United States',
            ]);
        }

        $query = Opportunity::whereHas('collections', function ($q) use ($userId, $selectedFolder) {
            $q->where('user_id', $userId);
            if ($selectedFolder && $selectedFolder !== 'all') {
                $q->where('name', $selectedFolder);
            }
        })->with(['collections' => function ($q) use ($userId) {
            $q->where('user_id', $userId);
        }, 'geoRegion']);

        if ($selectedType && $selectedType !== 'all') {
            $query->where('type', $selectedType);
        }

        $opportunities = match ($selectedSort) {
            'title' => $query->orderBy('title', 'asc')->get(),
            'funding' => $query->orderBy('funding_amount', 'desc')->get(),
            'gpa' => $query->orderBy('min_gpa', 'asc')->get(),
            default => $query->orderBy('deadline', 'asc')->get(),
        };

        // Group opportunities by folder
        $folders = [];
        foreach ($collections as $col) {
            if ($selectedFolder === 'all' || $selectedFolder === $col->name) {
                $opps = $col->opportunities()->with('geoRegion')->get();
                if ($opps->count() > 0 || $selectedFolder !== 'all') {
                    $folders[$col->name] = $opps;
                }
            }
        }

        $totalBookmarks = Opportunity::whereHas('collections', fn($q) => $q->where('user_id', $userId))->distinct()->count();

        return view('bookmarks.index', compact(
            'folders',
            'collections',
            'opportunities',
            'totalBookmarks',
            'selectedFolder',
            'selectedSort',
            'selectedType'
        ));
    }

    public function storeCollection(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Collection::firstOrCreate([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
        ]);

        return back()->with('success', "Folder \"{$validated['name']}\" created.");
    }

    public function store(Request $request, Opportunity $opportunity)
    {
        $validated = $request->validate([
            'collection_id' => ['nullable', 'exists:collections,id'],
            'folder' => ['nullable', 'string', 'max:255'],
        ]);

        $collectionId = $validated['collection_id'] ?? null;

        if (!empty($validated['folder']) && empty($collectionId)) {
            $col = Collection::firstOrCreate([
                'user_id' => Auth::id(),
                'name' => $validated['folder'],
            ]);
            $collectionId = $col->id;
        } elseif (empty($collectionId)) {
            $defaultCol = Collection::firstOrCreate([
                'user_id' => Auth::id(),
                'name' => 'Saved Opportunities',
            ]);
            $collectionId = $defaultCol->id;
        }

        $collection = Collection::where('id', $collectionId)->where('user_id', Auth::id())->firstOrFail();
        $collection->opportunities()->syncWithoutDetaching([$opportunity->id]);

        return back()->with('success', "\"{$opportunity->title}\" saved to folder \"{$collection->name}\".");
    }

    public function removeOpportunity(Request $request, Collection $collection, Opportunity $opportunity)
    {
        abort_if($collection->user_id !== Auth::id(), 403);

        $collection->opportunities()->detach($opportunity->id);

        return back()->with('success', "Removed \"{$opportunity->title}\" from {$collection->name}.");
    }

    public function destroyCollection(Collection $collection)
    {
        abort_if($collection->user_id !== Auth::id(), 403);

        $collection->opportunities()->detach();
        $collection->delete();

        return back()->with('success', "Folder \"{$collection->name}\" deleted.");
    }

    public function moveToTracker(Request $request, Opportunity $opportunity)
    {
        $application = Application::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'opportunity_id' => $opportunity->id,
            ],
            [
                'status' => 'Interested',
                'submitted_date' => null,
            ]
        );

        Task::autoScheduleForApplication($application);

        return redirect()->route('applications.tracker')->with('success', "\"{$opportunity->title}\" moved to Application Tracker in 'Interested' stage.");
    }
}