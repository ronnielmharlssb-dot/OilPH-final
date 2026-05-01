<?php

namespace App\Http\Controllers;

use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ComparisonController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $lat = (float) $request->query('lat', 14.5995);
        $lng = (float) $request->query('lng', 120.9842);
        $radius = min(max((float) $request->query('radius', 8), 1), 25);

        $stations = Station::query()->with('priceReports')->get()
            ->map(fn (Station $station) => $this->score($station, $lat, $lng))
            ->filter(fn (Station $station) => $station->distance_km <= $radius)
            ->sortByDesc('oilph_score')
            ->values();

        $lowestRegular = $stations
            ->filter(fn (Station $station) => is_numeric($station->regular_price))
            ->min(fn (Station $station) => (float) $station->regular_price);

        $nearestDistance = $stations->min('distance_km');

        $comparisons = $stations->map(function (Station $station) use ($lowestRegular, $nearestDistance) {
            return [
                'station' => $station,
                'pros' => $this->pros($station, $lowestRegular, $nearestDistance),
                'cons' => $this->cons($station, $lowestRegular, $nearestDistance),
            ];
        });

        return response()->view('compare', [
            'comparisons' => $comparisons,
            'lat' => $lat,
            'lng' => $lng,
            'radius' => $radius,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    private function pros(Station $station, ?float $lowestRegular, ?float $nearestDistance): array
    {
        $pros = [];

        if ($lowestRegular !== null && is_numeric($station->regular_price) && (float) $station->regular_price <= $lowestRegular) {
            $pros[] = 'Lowest regular fuel price in this comparison.';
        }

        if ($nearestDistance !== null && $station->distance_km <= $nearestDistance) {
            $pros[] = 'Nearest station from the selected location.';
        } elseif ($station->distance_km <= 3) {
            $pros[] = 'Close to the selected location.';
        }

        if ((float) $station->rating >= 4.5) {
            $pros[] = 'Strong customer rating.';
        }

        if ($station->service_summary !== 'No reports') {
            $pros[] = 'Has user service feedback.';
        }

        if ($station->queue_summary !== 'No queue reports') {
            $pros[] = 'Has queue time reports.';
        }

        if (count($station->amenities ?? []) >= 3) {
            $pros[] = 'Good amenity coverage.';
        }

        if ($station->open_24_hours) {
            $pros[] = 'Open 24 hours.';
        }

        return $pros ?: ['Balanced option with complete station details.'];
    }

    private function cons(Station $station, ?float $lowestRegular, ?float $nearestDistance): array
    {
        $cons = [];

        if ($lowestRegular !== null && is_numeric($station->regular_price) && (float) $station->regular_price > $lowestRegular) {
            $cons[] = 'Regular fuel costs more than the cheapest option shown.';
        }

        if ($nearestDistance !== null && $station->distance_km > max(5, $nearestDistance + 4)) {
            $cons[] = 'Farther from the selected location.';
        }

        if (! is_numeric($station->premium_price)) {
            $cons[] = 'Premium fuel is not listed.';
        }

        if (! is_numeric($station->diesel_price)) {
            $cons[] = 'Diesel is not listed.';
        }

        if ($station->service_summary === 'No reports') {
            $cons[] = 'No user service report yet.';
        }

        if ($station->queue_summary === 'No queue reports') {
            $cons[] = 'No queue time report yet.';
        }

        return $cons ?: ['No major drawback from the current data.'];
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
