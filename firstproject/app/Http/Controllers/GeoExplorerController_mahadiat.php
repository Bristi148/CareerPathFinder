<?php

namespace App\Http\Controllers;

use App\Models\Opportunity_mahadiat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GeoExplorerController_mahadiat extends Controller
{
    /**
     * Display interactive Leaflet.js map with opportunity pins by region and country.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // 1. Fetch opportunities
        $query = Opportunity_mahadiat::query();

        if ($request->filled('type') && $request->input('type') !== 'all') {
            $query->where('type', $request->input('type'));
        }

        $opportunities = $query->get();

        // 2. Comprehensive Country Coordinates Dictionary
        $countryCoordinates = [
            'United States'  => [37.0902, -95.7129],
            'USA'            => [37.0902, -95.7129],
            'United Kingdom' => [55.3781, -3.4360],
            'UK'             => [55.3781, -3.4360],
            'Germany'        => [51.1657, 10.4515],
            'Canada'         => [56.1304, -106.3468],
            'Australia'      => [-25.2744, 133.7751],
            'Japan'          => [36.2048, 138.2529],
            'France'         => [46.2276, 2.2137],
            'Netherlands'    => [52.1326, 5.2913],
            'Switzerland'    => [46.8182, 8.2275],
            'Singapore'      => [1.3521, 103.8198],
            'Sweden'         => [60.1282, 18.6435],
            'Norway'         => [60.4720, 8.4689],
            'Denmark'        => [56.2639, 9.5018],
            'Finland'        => [61.9241, 25.7482],
            'South Korea'    => [35.9078, 127.7669],
            'China'          => [35.8617, 104.1954],
            'India'          => [20.5937, 78.9629],
            'Brazil'         => [-14.2350, -51.9253],
            'Bangladesh'     => [23.6850, 90.3563],
            'Italy'          => [41.8719, 12.5674],
            'Spain'          => [40.4637, -3.7492],
            'Ireland'        => [53.1424, -7.6921],
            'New Zealand'    => [-40.9006, 174.8860],
            'Belgium'        => [50.5039, 4.4699],
            'Austria'        => [47.5162, 14.5501],
            'Global'         => [20.0000, 0.0000],
        ];

        // Track marker occurrences per location to add slight offsets preventing marker overlaps
        $locationCounts = [];

        $mapData = $opportunities->map(function ($op) use ($countryCoordinates, &$locationCounts) {
            $country = trim($op->country ?? 'Global');
            
            // Find coordinate match or default fallback
            $coords = $countryCoordinates[$country] ?? null;
            if (!$coords) {
                foreach ($countryCoordinates as $name => $c) {
                    if (str_contains(strtolower($country), strtolower($name))) {
                        $coords = $c;
                        break;
                    }
                }
            }

            if (!$coords) {
                // Fallback default coordinates
                $coords = [20.0000, 0.0000];
            }

            // Jitter / offset calculation for multiple pins in the same country
            $key = $country;
            $index = $locationCounts[$key] ?? 0;
            $locationCounts[$key] = $index + 1;

            $latOffset = ($index > 0) ? (sin($index) * 0.8) : 0;
            $lngOffset = ($index > 0) ? (cos($index) * 0.8) : 0;

            return [
                'id'             => $op->id,
                'title'          => $op->title,
                'type'           => $op->type,
                'country'        => $country,
                'funding'        => $op->funding_amount ? '$' . number_format($op->funding_amount, 2) : 'Fully Funded',
                'min_gpa'        => $op->min_gpa ? number_format($op->min_gpa, 2) : 'None',
                'deadline'       => $op->deadline ? \Carbon\Carbon::parse($op->deadline)->format('M d, Y') : 'Rolling Basis',
                'required_field' => $op->required_field ?? 'All Fields',
                'lat'            => $coords[0] + $latOffset,
                'lng'            => $coords[1] + $lngOffset,
                'url'            => route('opportunities-mahadiat.show', $op->id),
            ];
        });

        $categories = [
            'Scholarship',
            'Internship',
            'Job',
            'Fellowship',
            'Grant',
            'Competition',
            'Training Program'
        ];

        $pinnedCountriesCount = Opportunity_mahadiat::whereNotNull('country')
            ->where('country', '!=', '')
            ->distinct()
            ->count('country');

        return view('geo-map-mahadiat.index', [
            'mapDataJson'          => json_encode($mapData),
            'opportunitiesCount'   => $opportunities->count(),
            'pinnedCountriesCount' => $pinnedCountriesCount,
            'categories'           => $categories,
            'activeType'           => $request->input('type', 'all'),
            'userId'               => $userId,
        ]);
    }
}
