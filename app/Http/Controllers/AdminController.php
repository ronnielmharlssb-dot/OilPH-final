<?php

namespace App\Http\Controllers;

use App\Models\PriceHistory;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $lat = $request->filled('lat') ? (float) $request->query('lat') : null;
        $lng = $request->filled('lng') ? (float) $request->query('lng') : null;
        $radius = min(max((float) $request->query('radius', 25), 1), 50);

        $stations = Station::query()->with('priceReports')->orderBy('name')->get();

        if ($lat !== null && $lng !== null) {
            $stations = $stations
                ->map(function (Station $station) use ($lat, $lng) {
                    $station->distance_km = round($this->distanceKm($lat, $lng, (float) $station->latitude, (float) $station->longitude), 2);

                    return $station;
                })
                ->filter(fn (Station $station) => $station->distance_km <= $radius)
                ->sortBy('distance_km')
                ->values();
        }

        return view('admin.dashboard', [
            'stations' => $stations,
            'lat' => $lat,
            'lng' => $lng,
            'radius' => $radius,
        ]);
    }

    public function update(Request $request, Station $station): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'rating' => ['required', 'numeric', 'between:0,5'],
            'regular_price' => ['nullable', 'numeric', 'min:0'],
            'premium_price' => ['nullable', 'numeric', 'min:0'],
            'diesel_price' => ['nullable', 'numeric', 'min:0'],
            'amenities' => ['nullable', 'string'],
            'open_24_hours' => ['nullable', 'boolean'],
        ]);

        $originalPrices = $station->only(['regular_price', 'premium_price', 'diesel_price']);

        $station->update([
            ...$validated,
            'amenities' => collect(explode(',', $validated['amenities'] ?? ''))->map(fn ($item) => trim($item))->filter()->values()->all(),
            'open_24_hours' => $request->boolean('open_24_hours'),
            'verified_at' => now(),
        ]);

        foreach (['regular_price' => 'regular', 'premium_price' => 'premium', 'diesel_price' => 'diesel'] as $field => $fuel) {
            $newPrice = $validated[$field] ?? null;
            $oldPrice = $originalPrices[$field] ?? null;

            if (filled($newPrice) && (! is_numeric($oldPrice) || (float) $newPrice !== (float) $oldPrice)) {
                PriceHistory::query()->create([
                    'station_id' => $station->id,
                    'fuel_type' => $fuel,
                    'price' => $newPrice,
                    'recorded_at' => now(),
                ]);

                if (is_numeric($oldPrice) && abs((float) $newPrice - (float) $oldPrice) >= 2) {
                    $station->priceAlerts()->create([
                        'fuel_type' => $fuel,
                        'old_price' => $oldPrice,
                        'new_price' => $newPrice,
                        'difference' => abs((float) $newPrice - (float) $oldPrice),
                        'direction' => (float) $newPrice > (float) $oldPrice ? 'increased' : 'decreased',
                    ]);
                }
            }
        }

        return back()->with('status', "{$station->name} was updated.");
    }

    private function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earth = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $earth * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
