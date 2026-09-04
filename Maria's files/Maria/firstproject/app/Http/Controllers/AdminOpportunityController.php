<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use App\Models\GeoRegion;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminOpportunityController extends Controller
{
    public function index()
    {
        $opportunities = Opportunity::with('geoRegion')->orderBy('created_at', 'desc')->get();
        return view('admin.opportunities.index', compact('opportunities'));
    }

    public function create()
    {
        $geoRegions = GeoRegion::all();
        return view('admin.opportunities.create', compact('geoRegions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'geo_region_id' => 'required|exists:geo_regions,id',
            'country' => 'nullable|string|max:100',
            'funding_amount' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date',
            'min_gpa' => 'nullable|numeric|between:0,4.00',
            'required_field' => 'nullable|string|max:255',
            'acceptance_rate' => 'nullable|numeric|between:0,100.00',
            'avg_gpa' => 'nullable|numeric|between:0,4.00',
            'common_essay_prompts' => 'nullable|string',
            'interview_experiences' => 'nullable|string',
        ]);

        $opportunity = Opportunity::create($request->only([
            'title', 'type', 'geo_region_id', 'country', 'funding_amount', 'deadline', 'min_gpa', 'required_field'
        ]));

        if ($request->filled('acceptance_rate') || $request->filled('avg_gpa') || $request->filled('common_essay_prompts') || $request->filled('interview_experiences')) {
            if (Schema::hasColumn('reports', 'opportunity_id')) {
                Report::create([
                    'opportunity_id' => $opportunity->id,
                    'acceptance_rate' => $request->acceptance_rate,
                    'avg_gpa' => $request->avg_gpa,
                    'common_essay_prompts' => $request->common_essay_prompts,
                    'interview_experiences' => $request->interview_experiences,
                ]);
            }
        }

        return redirect()->route('admin.opportunities.index')
            ->with('status', 'Opportunity created successfully.');
    }

    public function edit($id)
    {
        $query = Opportunity::query();
        if (Schema::hasColumn('reports', 'opportunity_id')) {
            $query->with('report');
        }
        $opportunity = $query->findOrFail($id);
        $geoRegions = GeoRegion::all();
        return view('admin.opportunities.edit', compact('opportunity', 'geoRegions'));
    }

    public function update(Request $request, $id)
    {
        $opportunity = Opportunity::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'geo_region_id' => 'required|exists:geo_regions,id',
            'country' => 'nullable|string|max:100',
            'funding_amount' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date',
            'min_gpa' => 'nullable|numeric|between:0,4.00',
            'required_field' => 'nullable|string|max:255',
            'acceptance_rate' => 'nullable|numeric|between:0,100.00',
            'avg_gpa' => 'nullable|numeric|between:0,4.00',
            'common_essay_prompts' => 'nullable|string',
            'interview_experiences' => 'nullable|string',
        ]);

        $opportunity->update($request->only([
            'title', 'type', 'geo_region_id', 'country', 'funding_amount', 'deadline', 'min_gpa', 'required_field'
        ]));

        if (Schema::hasColumn('reports', 'opportunity_id')) {
            Report::updateOrCreate(
                ['opportunity_id' => $opportunity->id],
                [
                    'acceptance_rate' => $request->acceptance_rate,
                    'avg_gpa' => $request->avg_gpa,
                    'common_essay_prompts' => $request->common_essay_prompts,
                    'interview_experiences' => $request->interview_experiences,
                ]
            );
        }

        return redirect()->route('admin.opportunities.index')
            ->with('status', 'Opportunity updated successfully.');
    }

    public function destroy($id)
    {
        $opportunity = Opportunity::findOrFail($id);
        $opportunity->delete();

        return redirect()->route('admin.opportunities.index')
            ->with('status', 'Opportunity deleted successfully.');
    }
}
