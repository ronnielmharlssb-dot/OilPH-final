<?php

namespace App\Http\Controllers;

use App\Models\PriceHistory;
use App\Models\Station;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StationImportController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'stations' => ['required', 'array', 'min:1', 'max:20'],
            'stations.*.name' => ['required', 'string', 'max:255'],
            'stations.*.address' => ['nullable', 'string', 'max:255'],
            'stations.*.latitude' => ['required', 'numeric'],
            'stations.*.longitude' => ['required', 'numeric'],
            'stations.*.rating' => ['nullable', 'numeric', 'between:0,5'],
            'stations.*.types' => ['nullable', 'array'],
        ]);

        $created = 0;

        foreach ($validated['stations'] as $index => $place) {
            if (! $this->looksLikeFuelStation($place)) {
                continue;
            }

            $basePrice = 58.40 + (($index % 5) * 0.65);
            $station = Station::query()->firstOrCreate([
                'name' => $place['name'],
                'latitude' => round((float) $place['latitude'], 7),
                'longitude' => round((float) $place['longitude'], 7),
            ], [
                'brand' => $this->brandFromName($place['name']),
                'address' => $place['address'] ?? $place['name'],
                'city' => 'Google Places Area',
                'regular_price' => round($basePrice, 2),
                'premium_price' => round($basePrice + 5.25, 2),
                'diesel_price' => round(max(52, $basePrice - 2.10), 2),
                'amenities' => ['Google Places detected', 'Directions available'],
                'rating' => round((float) ($place['rating'] ?? 4.0), 1),
                'open_24_hours' => false,
                'verified_at' => now(),
            ]);

            if ($station->wasRecentlyCreated) {
                $created++;
                $this->createDefaultPriceHistory($station);
            }
        }

        return response()->json([
            'message' => "{$created} new gas stations imported from Google Places.",
            'created' => $created,
        ]);
    }

    private function brandFromName(string $name): string
    {
        return trim(strtok($name, ' ')) ?: 'Detected';
    }

    private function looksLikeFuelStation(array $place): bool
    {
        $name = strtolower($place['name']);
        $address = strtolower($place['address'] ?? '');
        $types = collect($place['types'] ?? [])->map(fn ($type) => strtolower((string) $type));

        if (! $types->contains('gas_station')) {
            return false;
        }

        $blockedWords = ['tower', 'hotel', 'restaurant', 'school', 'mall', 'market', 'terminal', 'church'];

        foreach ($blockedWords as $word) {
            if (str_contains($name, $word) && ! str_contains($name, 'gas')) {
                return false;
            }
        }

        return true;
    }

    private function createDefaultPriceHistory(Station $station): void
    {
        $station->update([
            'regular_price' => 92.00,
            'premium_price' => 93.00,
            'diesel_price' => 100.00,
        ]);

        $points = [
            ['recorded_at' => now()->subWeeks(2), 'prices' => ['regular' => 105.00, 'premium' => 104.00, 'diesel' => 150.00]],
            ['recorded_at' => now()->subWeek(), 'prices' => ['regular' => 100.00, 'premium' => 101.00, 'diesel' => 120.00]],
            ['recorded_at' => now(), 'prices' => ['regular' => 92.00, 'premium' => 93.00, 'diesel' => 100.00]],
        ];

        foreach ($points as $point) {
            foreach ($point['prices'] as $fuel => $price) {
                PriceHistory::query()->create([
                    'station_id' => $station->id,
                    'fuel_type' => $fuel,
                    'price' => $price,
                    'recorded_at' => $point['recorded_at'],
                ]);
            }
        }
    }
}
