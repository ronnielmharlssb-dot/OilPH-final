<?php

namespace Database\Seeders;

use App\Models\PriceHistory;
use App\Models\Station;
use Illuminate\Database\Seeder;

class StationPriceHistorySeeder extends Seeder
{
    public function run(): void
    {
        $points = [
            ['recorded_at' => now()->subWeeks(2), 'prices' => ['regular' => 105.00, 'premium' => 104.00, 'diesel' => 150.00]],
            ['recorded_at' => now()->subWeek(), 'prices' => ['regular' => 100.00, 'premium' => 101.00, 'diesel' => 120.00]],
            ['recorded_at' => now(), 'prices' => ['regular' => 92.00, 'premium' => 93.00, 'diesel' => 100.00]],
        ];

        Station::query()->each(function (Station $station) use ($points) {
            $station->update([
                'regular_price' => 92.00,
                'premium_price' => 93.00,
                'diesel_price' => 100.00,
                'verified_at' => now(),
            ]);

            PriceHistory::query()->where('station_id', $station->id)->delete();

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
        });
    }
}
