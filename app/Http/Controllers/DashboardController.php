<?php

namespace App\Http\Controllers;

use App\Models\Station;
use Illuminate\Http\Response;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $lat = (float) $request->query('lat', 14.5995);
        $lng = (float) $request->query('lng', 120.9842);
        $radius = min(max((float) $request->query('radius', 8), 1), 25);
        $sort = $request->query('sort', 'best_match');

        $stations = Station::query()->with(['priceHistories', 'priceReports'])->get()
            ->map(fn (Station $station) => $this->score($station, $lat, $lng))
            ->filter(fn (Station $station) => $station->distance_km <= $radius)
            ->values();

        $stations = match ($sort) {
            'lowest_regular_price' => $stations->sortBy(fn (Station $station) => is_numeric($station->regular_price) ? (float) $station->regular_price : PHP_FLOAT_MAX),
            'nearest_station' => $stations->sortBy('distance_km'),
            default => $stations->sortByDesc('oilph_score'),
        };

        return response()->view('dashboard', [
            'stations' => $stations,
            'lat' => $lat,
            'lng' => $lng,
            'radius' => $radius,
            'sort' => in_array($sort, ['best_match', 'lowest_regular_price', 'nearest_station'], true) ? $sort : 'best_match',
            'googleKey' => config('services.google_maps.api_key'),
            'priceAlerts' => $this->priceAlerts($stations),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    private function priceAlerts($stations): array
    {
        $stationIds = $stations->pluck('id');

        return \App\Models\PriceAlert::query()
            ->with('station')
            ->whereIn('station_id', $stationIds)
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($alert) => [
                'station' => $alert->station?->name ?? 'Station',
                'fuel' => ucfirst($alert->fuel_type),
                'current' => number_format((float) $alert->new_price, 2),
                'previous' => number_format((float) $alert->old_price, 2),
                'difference' => number_format((float) $alert->difference, 2),
                'direction' => $alert->direction,
                'recorded_at' => $alert->created_at,
            ])
            ->all();
    }

    private function score(Station $station, float $lat, float $lng): Station
    {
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
        $reportScore = min(12, $reportedAmenities->count() * 2) + $serviceScore + $queueScore;

        $station->distance_km = round($distance, 2);
        $station->report_score = round($reportScore, 1);
        $station->reported_amenities = $reportedAmenities->all();
        $ratedReports = $reports->filter(fn ($report) => is_numeric($report->service_rating));
        $qualityReports = $reports->whereNotNull('service_quality');
        $station->service_summary = $ratedReports->count()
            ? number_format($ratedReports->avg('service_rating'), 1).' stars'
            : ($qualityReports->count()
                ? ucfirst($qualityReports->countBy('service_quality')->sortDesc()->keys()->first())
                : 'No reports');
        $station->queue_summary = $reports->whereNotNull('queue_time_minutes')->count()
            ? round($reports->whereNotNull('queue_time_minutes')->avg('queue_time_minutes')).' min queue'
            : 'No queue reports';
        $station->oilph_score = round(
            max(0, 100 - (($regular - 56) * 3))
            + max(0, 40 - ($distance * 4))
            + (((float) $station->rating) * 8)
            + ($amenities * 3)
            + $reportScore
            + ($station->open_24_hours ? 8 : 0),
            1
        );

        return $station;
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
