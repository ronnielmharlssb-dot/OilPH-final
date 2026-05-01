<?php

namespace App\Http\Controllers;

use App\Models\Station;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StationController extends Controller
{
    public function show(Station $station): View
    {
        $station->load(['priceHistories', 'priceReports']);

        return view('stations.show', ['station' => $station]);
    }

    public function summary(Request $request, Station $station): JsonResponse
    {
        $station->loadMissing(['priceReports', 'priceHistories']);

        $lat = (float) $request->query('lat', 14.5995);
        $lng = (float) $request->query('lng', 120.9842);
        $distance = $this->distanceKm($lat, $lng, (float) $station->latitude, (float) $station->longitude);
        $regular = is_numeric($station->regular_price) ? (float) $station->regular_price : 65.00;
        $amenities = count($station->amenities ?? []);
        $reports = $station->priceReports->take(10);
        $reportedAmenities = $reports
            ->flatMap(fn ($report) => $report->amenities ?? [])
            ->unique()
            ->values();
        $serviceScore = $reports->avg(fn ($report) => $report->serviceScore()) ?? 0;
        $queueScore = $reports->avg(function ($report) {
            if (! is_numeric($report->queue_time_minutes)) {
                return 0;
            }

            return match (true) {
                $report->queue_time_minutes <= 5 => 8,
                $report->queue_time_minutes <= 10 => 4,
                $report->queue_time_minutes <= 20 => 0,
                default => -8,
            };
        }) ?? 0;
        $score = round(
            max(0, 100 - (($regular - 56) * 3))
            + max(0, 40 - ($distance * 4))
            + (((float) $station->rating) * 8)
            + ($amenities * 3)
            + min(12, $reportedAmenities->count() * 2)
            + $serviceScore
            + $queueScore
            + ($station->open_24_hours ? 8 : 0),
            1
        );

        return response()->json([
            'id' => $station->id,
            'name' => $station->name,
            'brand' => $station->brand,
            'city' => $station->city,
            'address' => $station->address,
            'lat' => (float) $station->latitude,
            'lng' => (float) $station->longitude,
            'distance' => number_format($distance, 2),
            'score' => number_format($score, 0),
            'rating' => number_format((float) $station->rating, 1),
            'regular' => filled($station->regular_price) ? number_format((float) $station->regular_price, 2) : 'N/A',
            'premium' => filled($station->premium_price) ? number_format((float) $station->premium_price, 2) : 'N/A',
            'diesel' => filled($station->diesel_price) ? number_format((float) $station->diesel_price, 2) : 'N/A',
            'url' => route('stations.show', $station),
            'summary_url' => route('stations.summary', $station),
            'directions' => 'https://www.google.com/maps/dir/?api=1&destination='.$station->latitude.','.$station->longitude,
            'amenities' => collect($station->amenities ?? [])->merge($reportedAmenities)->unique()->values()->all(),
            'service' => $reports->whereNotNull('service_rating')->count()
                ? number_format($reports->whereNotNull('service_rating')->avg('service_rating'), 1).' stars'
                : ($reports->whereNotNull('service_quality')->count()
                    ? ucfirst($reports->whereNotNull('service_quality')->countBy('service_quality')->sortDesc()->keys()->first())
                    : 'No reports'),
            'queue' => $reports->whereNotNull('queue_time_minutes')->count()
                ? round($reports->whereNotNull('queue_time_minutes')->avg('queue_time_minutes')).' min queue'
                : 'No queue reports',
            'history' => $station->priceHistories
                ->sortBy('recorded_at')
                ->groupBy('fuel_type')
                ->map(fn ($points) => $points->map(fn ($point) => [
                    'price' => (float) $point->price,
                    'label' => $point->recorded_at?->format('M j') ?? '',
                    'date' => $point->recorded_at?->toDateString() ?? '',
                ])->values())
                ->all(),
        ]);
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
