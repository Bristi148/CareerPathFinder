<?php

namespace App\Http\Controllers;

use App\Models\Opportunity_mahadiat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OpportunityController_mahadiat extends Controller
{
    /**
     * Display a listing of opportunities with search, filter, and categorization.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = Opportunity_mahadiat::query();

        // 1. Keyword search (title, required field, country)
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('required_field', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%");
            });
        }

        // 2. Category / Type filter
        if ($request->filled('type') && $request->input('type') !== 'all') {
            $query->where('type', $request->input('type'));
        }

        // 3. Country filter
        if ($request->filled('country')) {
            $query->where('country', $request->input('country'));
        }

        // 4. Maximum GPA requirement filter
        if ($request->filled('max_gpa')) {
            $query->where('min_gpa', '<=', floatval($request->input('max_gpa')));
        }

        // 5. Minimum Funding filter
        if ($request->filled('min_funding')) {
            $query->where('funding_amount', '>=', floatval($request->input('min_funding')));
        }

        // 6. Sorting logic
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'deadline_asc':
                $query->whereNotNull('deadline')->orderBy('deadline', 'asc');
                break;
            case 'funding_desc':
                $query->orderBy('funding_amount', 'desc');
                break;
            case 'gpa_asc':
                $query->orderBy('min_gpa', 'asc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');
                break;
        }

        // Execute paginated query
        $opportunities = $query->paginate(9)->withQueryString();

        // Standard categories defined for the system
        $categories = [
            'Scholarship',
            'Internship',
            'Job',
            'Fellowship',
            'Grant',
            'Competition',
            'Training Program'
        ];

        // Retrieve type counts for category badges
        $typeCountsRaw = Opportunity_mahadiat::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->pluck('total', 'type')
            ->toArray();

        $typeCounts = [];
        $totalOpportunities = Opportunity_mahadiat::count();
        foreach ($categories as $cat) {
            $typeCounts[$cat] = $typeCountsRaw[$cat] ?? 0;
        }

        // Distinct list of countries for dropdown filter
        $countries = Opportunity_mahadiat::whereNotNull('country')
            ->where('country', '!=', '')
            ->distinct()
            ->orderBy('country', 'asc')
            ->pluck('country');

        return view('opportunity-mahadiat.index', [
            'opportunities'      => $opportunities,
            'categories'         => $categories,
            'typeCounts'         => $typeCounts,
            'totalOpportunities' => $totalOpportunities,
            'countries'          => $countries,
            'filters'            => $request->all(),
            'userId'             => $userId,
        ]);
    }

    /**
     * Display details of a specific opportunity.
     */
    public function show($id)
    {
        $userId = Auth::id();
        $opportunity = Opportunity_mahadiat::findOrFail($id);

        // Fetch related opportunities of the same type
        $relatedOpportunities = Opportunity_mahadiat::where('type', $opportunity->type)
            ->where('id', '!=', $opportunity->id)
            ->limit(3)
            ->get();

        return view('opportunity-mahadiat.show', [
            'opportunity'          => $opportunity,
            'relatedOpportunities' => $relatedOpportunities,
            'userId'               => $userId,
        ]);
    }
}
