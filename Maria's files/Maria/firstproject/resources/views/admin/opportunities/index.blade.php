@extends('layout')
@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Admin: Manage Listings</h1>
        <p class="text-slate-500 text-sm mt-0.5">Add, edit, verify, or remove opportunities.</p>
    </div>
    <a href="{{ route('admin.opportunities.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition shadow-sm">
        + Create Opportunity
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm text-slate-600">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 font-semibold text-slate-700">
                    <th class="px-6 py-4">Title</th>
                    <th class="px-6 py-4">Type</th>
                    <th class="px-6 py-4">Region</th>
                    <th class="px-6 py-4">Funding</th>
                    <th class="px-6 py-4">Deadline</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($opportunities as $opp)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $opp->title }}</td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-slate-100 border text-slate-600">
                                {{ $opp->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $opp->geoRegion ? $opp->geoRegion->name : 'N/A' }}</td>
                        <td class="px-6 py-4">${{ $opp->funding_amount ? number_format($opp->funding_amount, 0) : 'N/A' }}</td>
                        <td class="px-6 py-4 text-xs">{{ $opp->deadline ? $opp->deadline->format('Y-m-d') : 'N/A' }}</td>
                        <td class="px-6 py-4 text-right space-x-3">
                            <a href="{{ route('admin.opportunities.edit', $opp->id) }}" class="text-indigo-600 hover:underline font-semibold">Edit</a>
                            <form method="POST" action="{{ route('admin.opportunities.destroy', $opp->id) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline font-semibold" onclick="return confirm('Are you sure you want to delete this opportunity?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-400 italic">No opportunities found in database.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
