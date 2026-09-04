@extends('layout')

@section('content')
<!-- Leaflet.js CDN Assets -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<div class="space-y-8">
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-teal-700 via-emerald-800 to-slate-900 rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold text-emerald-200 mb-4 border border-white/20">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2v1.5a2.5 2.5 0 002.5 2.5h.5a2 2 0 012 2v1.838M12 21a9 9 0 100-18 9 9 0 000 18z"></path>
                </svg>
                Geo-Spatial Mapping System (Feature 5)
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Global Geo-Map Explorer
            </h1>
            <p class="mt-3 text-emerald-100 text-base leading-relaxed">
                Explore worldwide scholarships, internships, jobs, grants, and training opportunities mapped by geographical region and country coordinates.
            </p>
        </div>
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-400/10 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <!-- Map Overview & Metrics Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-6 text-sm">
            <div>
                <span class="text-xs text-slate-400 font-medium block uppercase tracking-wider">Mapped Opportunities</span>
                <span class="text-xl font-bold text-slate-900">{{ $opportunitiesCount }} Pinned</span>
            </div>
            <div class="h-8 w-px bg-slate-200"></div>
            <div>
                <span class="text-xs text-slate-400 font-medium block uppercase tracking-wider">Countries Covered</span>
                <span class="text-xl font-bold text-slate-900">{{ $pinnedCountriesCount }} Destinations</span>
            </div>
        </div>

        <div class="flex items-center gap-2 text-xs text-slate-500">
            <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Leaflet.js & OpenStreetMap Powered
        </div>
    </div>

    <!-- Category Pills Quick Filter -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
        <a href="{{ route('geo-map-mahadiat.index') }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition shrink-0 border {{ $activeType == 'all' ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50 hover:text-slate-900' }}">
            All Global Opportunities
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('geo-map-mahadiat.index', ['type' => $cat]) }}"
               class="px-4 py-2 rounded-xl text-sm font-medium transition shrink-0 border {{ $activeType == $cat ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50 hover:text-slate-900' }}">
                {{ $cat }}
            </a>
        @endforeach
    </div>

    <!-- Leaflet Interactive Map Canvas -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm space-y-4">
        <div id="map" class="h-[600px] w-full rounded-xl z-0 border border-slate-200"></div>
    </div>
</div>

<!-- Leaflet Map Initialization Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Parse JSON map data passed from controller
        const mapData = {!! $mapDataJson !!};

        // Initialize Leaflet Map centered globally
        const map = L.map('map').setView([25.0, 10.0], 2);

        // Add OpenStreetMap tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        const markersGroup = L.featureGroup();

        // Render markers for each opportunity
        mapData.forEach(function (item) {
            if (item.lat && item.lng) {
                const marker = L.marker([item.lat, item.lng]).addTo(markersGroup);

                // Build rich HTML popup card inside map marker
                const popupContent = `
                    <div class="p-1 space-y-2 max-w-xs text-left font-sans">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                ${item.type}
                            </span>
                            <span class="text-[10px] text-slate-500 font-semibold">📍 ${item.country}</span>
                        </div>
                        <h4 class="text-xs font-bold text-slate-900 line-clamp-2 leading-tight">
                            ${item.title}
                        </h4>
                        <div class="bg-slate-50 p-2 rounded-lg text-[11px] space-y-1 border border-slate-100">
                            <div class="flex justify-between text-slate-600">
                                <span>Funding:</span>
                                <strong class="text-slate-900">${item.funding}</strong>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Min GPA:</span>
                                <strong class="text-slate-900">${item.min_gpa}</strong>
                            </div>
                        </div>
                        <div class="pt-1">
                            <a href="${item.url}" class="block text-center w-full bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-semibold py-1.5 px-3 rounded-lg transition shadow-sm">
                                View Details & Requirements →
                            </a>
                        </div>
                    </div>
                `;

                marker.bindPopup(popupContent);
            }
        });

        // Auto-fit map bounds if markers exist
        if (mapData.length > 0) {
            map.addLayer(markersGroup);
            // Optionally fit bounds if multiple markers exist
            try {
                map.fitBounds(markersGroup.getBounds().pad(0.1));
            } catch (e) {
                // fallback if bounds single point
            }
        }
    });
</script>
@endsection
