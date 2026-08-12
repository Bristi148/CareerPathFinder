<?php

namespace App\Http\Controllers;

use App\Models\Opportunity_mahadiat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SearchController_mahadiat extends Controller
{
    /**
     * Handle advanced multi-parameter search and filtering for opportunities.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = Opportunity_mahadiat::query();

        // 1. Keyword search (title, required field, country)
        $query->when($request->filled('q'), function ($q) use ($request) {
            $keyword = trim($request->input('q'));
            $q->where(function ($sub) use ($keyword) {
                $sub->where('title', 'like', "%{$keyword}%")
                    ->orWhere('required_field', 'like', "%{$keyword}%")
                    ->orWhere('country', 'like', "%{$keyword}%");
            });
        });

        // 2. Opportunity Type / Category Filter
        $query->when($request->filled('type') && $request->input('type') !== 'all', function ($q) use ($request) {
            $type = $request->input('type');
            if (is_array($type)) {
                $q->whereIn('type', $type);
            } else {
                $q->where('type', $type);
            }
        });

        // 3. Country Filter
        $query->when($request->filled('country') && $request->input('country') !== 'all', function ($q) use ($request) {
            $q->where('country', $request->input('country'));
        });

        // 4. Field of Study / Discipline Filter
        $query->when($request->filled('required_field') && $request->input('required_field') !== 'all', function ($q) use ($request) {
            $q->where('required_field', 'like', '%' . $request->input('required_field') . '%');
        });

        // 5. Min Funding Amount Filter
        $query->when($request->filled('min_funding'), function ($q) use ($request) {
            $q->where('funding_amount', '>=', (float) $request->input('min_funding'));
        });

        // 6. Max Funding Amount Filter
        $query->when($request->filled('max_funding'), function ($q) use ($request) {
            $q->where('funding_amount', '<=', (float) $request->input('max_funding'));
        });

        // 7. Max Required GPA Threshold Filter
        $query->when($request->filled('max_gpa'), function ($q) use ($request) {
            $q->where(function ($sub) use ($request) {
                $sub->whereNull('min_gpa')
                    ->orWhere('min_gpa', '<=', (float) $request->input('max_gpa'));
            });
        });

        // 8. Deadline Status Filter
        $query->when($request->filled('deadline_status'), function ($q) use ($request) {
            $status = $request->input('deadline_status');
            $today = Carbon::today();

            if ($status === 'active') {
                $q->where(function ($sub) use ($today) {
                    $sub->whereNull('deadline')
                        ->orWhere('deadline', '>=', $today);
                });
            } elseif ($status === 'upcoming') {
                $q->whereNotNull('deadline')
                    ->whereBetween('deadline', [$today, $today->copy()->addDays(30)]);
            } elseif ($status === 'past') {
                $q->whereNotNull('deadline')
                    ->where('deadline', '<', $today);
            }
        });

        // 9. Sorting
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'funding_desc':
                $query->orderBy('funding_amount', 'desc');
                break;
            case 'funding_asc':
                $query->orderBy('funding_amount', 'asc');
                break;
            case 'deadline_asc':
                $query->whereNotNull('deadline')->orderBy('deadline', 'asc');
                break;
            case 'gpa_asc':
                $query->orderBy('min_gpa', 'asc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');
                break;
        }

        // Execute paginated search
        $opportunities = $query->paginate(9)->withQueryString();

        // Retrieve dropdown metadata options
        $allTypes = [
            'Scholarship',
            'Internship',
            'Job',
            'Fellowship',
            'Grant',
            'Competition',
            'Training Program'
        ];

        $countries = Opportunity_mahadiat::whereNotNull('country')
            ->where('country', '!=', '')
            ->distinct()
            ->orderBy('country', 'asc')
            ->pluck('country');

        $fields = Opportunity_mahadiat::whereNotNull('required_field')
            ->where('required_field', '!=', '')
            ->distinct()
            ->orderBy('required_field', 'asc')
            ->pluck('required_field');

        return view('search-mahadiat.index', [
            'opportunities' => $opportunities,
            'allTypes'      => $allTypes,
            'countries'     => $countries,
            'fields'        => $fields,
            'filters'       => $request->all(),
            'userId'        => $userId,
        ]);
    }
}
