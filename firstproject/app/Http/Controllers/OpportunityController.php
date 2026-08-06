<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    public function index(Request $request)
    {
        $profile = auth()->check() ? auth()->user()->profile()->first() : null;

        $filters = $request->only([
            'country',
            'type',
            'funding_amount_min',
            'required_field',
            'min_gpa',
            'deadline_before',
            'organization_type',
            'work_mode',
        ]);

        $query = Opportunity::query()
            ->search($request->input('search'))
            ->filter($filters);

        if ($profile) {
            $query = $query->recommendedFor($profile);
        }

        $opportunities = $query
            ->orderByDesc('created_at')
            ->paginate(12)
            ->appends($request->only(['search', 'type']));

        if ($profile) {
            $opportunities->getCollection()->transform(function ($opportunity) use ($profile) {
                $opportunity->eligibility = $opportunity->getEligibilityStatusFor($profile);
                return $opportunity;
            });
        }

        $regions = [
            ['name' => 'North America', 'countries' => ['USA', 'Canada', 'Mexico']],
            ['name' => 'Europe', 'countries' => ['UK', 'Germany', 'France', 'Netherlands']],
            ['name' => 'Asia', 'countries' => ['Singapore', 'Japan', 'South Korea', 'India']],
            ['name' => 'Africa', 'countries' => ['Nigeria', 'Kenya', 'South Africa']],
            ['name' => 'Australia & Pacific', 'countries' => ['Australia', 'New Zealand']],
        ];

        $countryCounts = Opportunity::query()
            ->selectRaw('country, COUNT(*) as count')
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderByDesc('count')
            ->get();

        return view('opportunities.index', [
            'opportunities' => $opportunities,
            'types' => Opportunity::availableTypes(),
            'selectedType' => $request->input('type'),
            'search' => $request->input('search'),
            'filters' => $filters,
            'regions' => $regions,
            'countryCounts' => $countryCounts,
        ]);
    }
}
