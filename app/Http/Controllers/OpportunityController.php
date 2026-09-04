<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use App\Models\GeoRegion;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OpportunityController extends Controller
{
    public function index(Request $request)
    {
        $selectedType = $request->query('type', 'all');
        $selectedRegion = $request->query('region', 'all');
        $search = $request->query('q');

        $query = Opportunity::with(['geoRegion', 'reports', 'successStories']);

        if ($selectedType && $selectedType !== 'all') {
            $query->where('type', $selectedType);
        }

        if ($selectedRegion && $selectedRegion !== 'all') {
            $query->where('geo_region_id', $selectedRegion);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%")
                  ->orWhere('required_field', 'like', "%{$search}%");
            });
        }

        $opportunities = $query->orderBy('deadline', 'asc')->get();
        $regions = GeoRegion::orderBy('name')->get();
        $userCollections = Collection::where('user_id', Auth::id())->orderBy('name')->get();

        return view('opportunities.index', compact('opportunities', 'regions', 'userCollections', 'selectedType', 'selectedRegion', 'search'));
    }

    public function show(Opportunity $opportunity)
    {
        $opportunity->load(['geoRegion', 'reports', 'successStories.user']);
        $userCollections = Collection::where('user_id', Auth::id())->orderBy('name')->get();

        return view('opportunities.show', compact('opportunity', 'userCollections'));
    }
}
