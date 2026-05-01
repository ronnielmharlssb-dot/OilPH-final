<?php

namespace App\Http\Controllers;

use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PriceReportController extends Controller
{
    public function store(Request $request, Station $station): RedirectResponse
    {
        $validated = $request->validate([
            'reporter_name' => ['required', 'max:120'],
            'regular_price' => ['nullable', 'numeric', 'min:0'],
            'premium_price' => ['nullable', 'numeric', 'min:0'],
            'diesel_price' => ['nullable', 'numeric', 'min:0'],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['string', 'max:80'],
            'other_amenity' => ['nullable', 'string', 'max:120'],
            'service_quality' => ['nullable', 'in:good,okay,poor'],
            'service_rating' => ['nullable', 'integer', 'between:1,5'],
            'queue_time_minutes' => ['nullable', 'integer', 'min:0', 'max:180'],
            'comment' => ['nullable', 'max:500'],
        ]);

        $amenities = collect($validated['amenities'] ?? [])
            ->push($validated['other_amenity'] ?? null)
            ->map(fn ($amenity) => trim((string) $amenity))
            ->filter()
            ->unique()
            ->values()
            ->all();

        unset($validated['other_amenity']);
        $validated['amenities'] = $amenities;

        $station->priceReports()->create($validated);

        return back()->with('status', 'Thanks. Your station report was added to the OilPH score.');
    }
}
