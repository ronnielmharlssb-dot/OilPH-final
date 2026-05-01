<?php

namespace Database\Seeders;

use App\Models\PriceHistory;
use App\Models\Station;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->create([
            'name' => 'OilPH Admin',
            'email' => 'admin@oilph.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::query()->create([
            'name' => 'OilPH User',
            'email' => 'user@oilph.test',
            'password' => 'password',
            'role' => 'user',
        ]);

        $stations = [
            ['Petron Guadalupe', 'Petron', 'EDSA Guadalupe, Makati', 'Makati', 14.565045, 121.045074, 60.80, 66.20, 57.30, ['Restroom', 'Air pump', 'Convenience store', 'Card payment'], 4.6, true],
            ['Shell C5 Bagong Ilog', 'Shell', 'C5 Road, Pasig', 'Pasig', 14.556905, 121.074556, 61.40, 67.05, 58.10, ['ATM', 'Select store', 'Restroom', 'Car wash'], 4.7, true],
            ['Unioil Shaw Boulevard', 'Unioil', 'Shaw Boulevard, Mandaluyong', 'Mandaluyong', 14.581468, 121.045185, 58.90, null, 56.70, ['Air pump', 'Card payment'], 4.2, false],
            ['Caltex Chino Roces', 'Caltex', 'Chino Roces Avenue, Makati', 'Makati', 14.553213, 121.015954, 59.95, 65.45, null, ['Restroom', 'Convenience store'], 4.1, false],
        ];

        foreach ($stations as [$name, $brand, $address, $city, $lat, $lng, $regular, $premium, $diesel, $amenities, $rating, $open]) {
            $station = Station::query()->create([
                'name' => $name,
                'brand' => $brand,
                'address' => $address,
                'city' => $city,
                'latitude' => $lat,
                'longitude' => $lng,
                'regular_price' => $regular,
                'premium_price' => $premium,
                'diesel_price' => $diesel,
                'amenities' => $amenities,
                'rating' => $rating,
                'open_24_hours' => $open,
                'verified_at' => now()->subMinutes(rand(20, 180)),
            ]);

            foreach (['regular' => $regular, 'premium' => $premium, 'diesel' => $diesel] as $fuel => $price) {
                if (! is_numeric($price)) {
                    continue;
                }

                foreach ([5, 4, 3, 2, 1, 0] as $step) {
                    PriceHistory::query()->create([
                        'station_id' => $station->id,
                        'fuel_type' => $fuel,
                        'price' => round($price + (($step - 2) * 0.15), 2),
                        'recorded_at' => now()->subHours($step * 2),
                    ]);
                }
            }
        }

        Station::query()->first()?->priceReports()->create([
            'reporter_name' => 'Mika',
            'regular_price' => 60.75,
            'premium_price' => 66.20,
            'diesel_price' => 57.25,
            'amenities' => ['Restroom', 'Air pump'],
            'service_quality' => 'good',
            'service_rating' => 5,
            'queue_time_minutes' => 4,
            'comment' => 'Pump price matched the signage this morning.',
        ]);

        $this->call(StationPriceHistorySeeder::class);
    }
}
