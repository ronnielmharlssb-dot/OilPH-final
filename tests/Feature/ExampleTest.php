<?php

namespace Tests\Feature;

use App\Models\PriceHistory;
use App\Models\Station;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed();

        $response = $this->actingAs(User::where('email', 'user@oilph.test')->first())->get('/');

        $response
            ->assertStatus(200)
            ->assertSee('OilPh')
            ->assertSee('Recommended Monitored Stations');
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_regular_users_cannot_access_admin_area(): void
    {
        $this->seed();

        $this->actingAs(User::where('email', 'user@oilph.test')->first())
            ->get(route('admin.stations.index'))
            ->assertForbidden();
    }

    public function test_dashboard_can_sort_stations_by_lowest_regular_price(): void
    {
        $this->seed();

        $response = $this->actingAs(User::where('email', 'user@oilph.test')->first())
            ->get('/?lat=14.5995&lng=120.9842&radius=25&sort=lowest_regular_price');

        $response
            ->assertOk()
            ->assertSee('value="lowest_regular_price" selected', false)
            ->assertSeeInOrder([
                'Unioil Shaw Boulevard',
                'Caltex Chino Roces',
                'Petron Guadalupe',
                'Shell C5 Bagong Ilog',
            ]);
    }

    public function test_dashboard_can_sort_stations_by_nearest_station(): void
    {
        $this->seed();

        $response = $this->actingAs(User::where('email', 'user@oilph.test')->first())
            ->get('/?lat=14.565045&lng=121.045074&radius=25&sort=nearest_station');

        $response
            ->assertOk()
            ->assertSee('value="nearest_station" selected', false)
            ->assertSeeInOrder([
                'Petron Guadalupe',
                'Unioil Shaw Boulevard',
            ]);
    }

    public function test_dashboard_radius_filters_stations_by_distance(): void
    {
        $this->seed();

        $user = User::where('email', 'user@oilph.test')->first();

        $this->actingAs($user)
            ->get('/?lat=14.565045&lng=121.045074&radius=1')
            ->assertOk()
            ->assertSee('Petron Guadalupe')
            ->assertDontSee('Shell C5 Bagong Ilog');

        $this->actingAs($user)
            ->get('/?lat=14.565045&lng=121.045074&radius=10')
            ->assertOk()
            ->assertSee('Petron Guadalupe')
            ->assertSee('Shell C5 Bagong Ilog');
    }

    public function test_users_can_open_station_comparison_page(): void
    {
        $this->seed();

        $response = $this->actingAs(User::where('email', 'user@oilph.test')->first())
            ->get(route('compare', [
                'lat' => 14.565045,
                'lng' => 121.045074,
                'radius' => 10,
            ]));

        $response
            ->assertOk()
            ->assertSee('Station Comparison')
            ->assertSee('Pros')
            ->assertSee('Cons')
            ->assertSee('Petron Guadalupe');
    }

    public function test_admin_price_updates_are_shown_on_the_dashboard(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@oilph.test')->first();
        $station = Station::where('name', 'Petron Guadalupe')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.stations.update', $station), [
            'name' => $station->name,
            'brand' => $station->brand,
            'city' => $station->city,
            'address' => $station->address,
            'latitude' => $station->latitude,
            'longitude' => $station->longitude,
            'rating' => $station->rating,
            'regular_price' => 49.25,
            'premium_price' => $station->premium_price,
            'diesel_price' => $station->diesel_price,
            'amenities' => implode(', ', $station->amenities ?? []),
            'open_24_hours' => $station->open_24_hours ? '1' : null,
        ])->assertRedirect();

        $this->assertDatabaseHas('stations', [
            'id' => $station->id,
            'regular_price' => 49.25,
        ]);

        $response = $this->actingAs($admin)
            ->get('/?lat=14.565045&lng=121.045074&radius=1');

        $response
            ->assertOk()
            ->assertSee('PHP 49.25');

        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_significant_admin_price_change_creates_user_fuel_alert(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@oilph.test')->first();
        $user = User::where('email', 'user@oilph.test')->first();
        $station = Station::where('name', 'Petron Guadalupe')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.stations.update', $station), [
            'name' => $station->name,
            'brand' => $station->brand,
            'city' => $station->city,
            'address' => $station->address,
            'latitude' => $station->latitude,
            'longitude' => $station->longitude,
            'rating' => $station->rating,
            'regular_price' => 97.50,
            'premium_price' => $station->premium_price,
            'diesel_price' => $station->diesel_price,
            'amenities' => implode(', ', $station->amenities ?? []),
            'open_24_hours' => $station->open_24_hours ? '1' : null,
        ])->assertRedirect();

        $response = $this->actingAs($user)
            ->get('/?lat=14.565045&lng=121.045074&radius=1')
            ->assertOk()
            ->assertSee('Fuel Alerts');

        $alerts = collect($response->viewData('priceAlerts'));

        $this->assertTrue($alerts->contains(fn (array $alert) => $alert['station'] === 'Petron Guadalupe'
            && $alert['fuel'] === 'Regular'
            && $alert['direction'] === 'increased'
            && $alert['difference'] === '5.50'), $alerts->toJson());
    }

    public function test_admin_station_list_filters_by_selected_location_radius(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@oilph.test')->first();

        $this->actingAs($admin)
            ->get(route('admin.stations.index', [
                'lat' => 18.062174,
                'lng' => 120.549221,
                'radius' => 25,
            ]))
            ->assertOk()
            ->assertDontSee('Caltex Chino Roces')
            ->assertSee('No monitored stations are within this admin search radius yet.');

        $this->actingAs($admin)
            ->get(route('admin.stations.index', [
                'lat' => 14.553213,
                'lng' => 121.015954,
                'radius' => 2,
            ]))
            ->assertOk()
            ->assertSee('Caltex Chino Roces')
            ->assertSee('km from selected location');
    }

    public function test_user_reports_include_amenities_service_queue_and_affect_score(): void
    {
        $this->seed();

        $user = User::where('email', 'user@oilph.test')->first();
        $station = Station::where('name', 'Shell C5 Bagong Ilog')->firstOrFail();

        $beforeScore = $this->actingAs($user)
            ->get('/?lat=14.556905&lng=121.074556&radius=1')
            ->viewData('stations')
            ->firstWhere('id', $station->id)
            ->oilph_score;

        $this->actingAs($user)->post(route('reports.store', $station), [
            'reporter_name' => 'OilPH User',
            'regular_price' => 61.25,
            'premium_price' => 66.80,
            'diesel_price' => 58.00,
            'amenities' => ['Restroom', 'Card payment'],
            'other_amenity' => 'Water refill',
            'service_rating' => 5,
            'queue_time_minutes' => 3,
            'comment' => 'Fast staff and short queue.',
        ])->assertRedirect();

        $this->assertDatabaseHas('price_reports', [
            'station_id' => $station->id,
            'service_rating' => 5,
            'queue_time_minutes' => 3,
        ]);

        $report = $station->priceReports()->latest()->firstOrFail();

        $this->assertSame(['Restroom', 'Card payment', 'Water refill'], $report->amenities);

        $afterStation = $this->actingAs($user)
            ->get('/?lat=14.556905&lng=121.074556&radius=1')
            ->assertOk()
            ->assertSee('5.0 stars')
            ->assertSee('3 min queue')
            ->viewData('stations')
            ->firstWhere('id', $station->id);

        $this->assertGreaterThan($beforeScore, $afterStation->oilph_score);
    }

    public function test_users_can_import_detected_google_places_gas_stations(): void
    {
        $this->seed();

        $user = User::where('email', 'user@oilph.test')->first();

        $response = $this->actingAs($user)->postJson(route('stations.import'), [
            'stations' => [
                [
                    'name' => 'Shell Ortigas Gas Station',
                    'address' => 'Ortigas Avenue, Pasig fuel station',
                    'latitude' => 14.5861234,
                    'longitude' => 121.0612345,
                    'rating' => 4.4,
                    'types' => ['gas_station', 'point_of_interest'],
                ],
                [
                    'name' => 'Ortigas Mall',
                    'address' => 'Ortigas Center',
                    'latitude' => 14.5869999,
                    'longitude' => 121.0629999,
                    'rating' => 4.8,
                    'types' => ['shopping_mall'],
                ],
            ],
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'created' => 1,
                'message' => '1 new gas stations imported from Google Places.',
            ]);

        $station = Station::where('name', 'Shell Ortigas Gas Station')->firstOrFail();

        $this->assertSame('Shell', $station->brand);
        $this->assertSame('Google Places Area', $station->city);
        $this->assertSame(['Google Places detected', 'Directions available'], $station->amenities);
        $this->assertDatabaseMissing('stations', ['name' => 'Ortigas Mall']);
        $this->assertSame('92.00', $station->regular_price);
        $this->assertSame('93.00', $station->premium_price);
        $this->assertSame('100.00', $station->diesel_price);
        $this->assertSame(9, PriceHistory::where('station_id', $station->id)->count());
    }

    public function test_station_import_does_not_create_duplicate_detected_stations(): void
    {
        $this->seed();

        $user = User::where('email', 'user@oilph.test')->first();
        $payload = [
            'stations' => [
                [
                    'name' => 'Petron Duplicate Gas Station',
                    'address' => 'EDSA fuel stop',
                    'latitude' => 14.5111111,
                    'longitude' => 121.0222222,
                    'types' => ['gas_station'],
                ],
            ],
        ];

        $this->actingAs($user)->postJson(route('stations.import'), $payload)->assertOk()->assertJson(['created' => 1]);
        $this->actingAs($user)->postJson(route('stations.import'), $payload)->assertOk()->assertJson(['created' => 0]);

        $station = Station::where('name', 'Petron Duplicate Gas Station')->firstOrFail();

        $this->assertSame(1, Station::where('name', 'Petron Duplicate Gas Station')->count());
        $this->assertSame(9, PriceHistory::where('station_id', $station->id)->count());
    }
}
