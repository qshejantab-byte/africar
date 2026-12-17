<?php

namespace Tests\Feature;

use App\Models\Vehicle;
use App\Support\Hours;
use App\Support\Trip;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function trip(array $changes = []): array
    {
        return $changes + Trip::default()->values;
    }

    public function test_every_public_page_opens(): void
    {
        $this->get('/')->assertOk()->assertSee('Car rental in Kigali, for every road in Rwanda');
        $this->get('/photo-credits')->assertOk()->assertSee('CC BY-SA 4.0');
        foreach (Vehicle::active()->get() as $vehicle) {
            $this->get(route('vehicle', $vehicle))->assertOk()->assertSee($vehicle->name);
        }
        $this->get('/fleet/unknown')->assertNotFound();
    }

    public function test_search_lists_only_vehicles_with_enough_seats(): void
    {
        $this->get(route('search', $this->trip(['people' => '7'])))->assertOk()
            ->assertSee('Toyota Prado')->assertDontSee('Suzuki Swift');
    }

    public function test_every_search_result_leads_to_booking_and_to_the_showroom(): void
    {
        $trip = $this->trip();
        $page = $this->get(route('search', $trip))->assertOk();
        foreach (Vehicle::active()->where('seats', '>=', 2)->get() as $vehicle) {
            $page->assertSee(route('vehicle', ['vehicle' => $vehicle] + $trip));
            if ($vehicle->photos) {
                $page->assertSee(route('vehicle.showroom', ['vehicle' => $vehicle] + $trip));
            }
        }
        $page->assertSee('See details and book')->assertSee('Open the showroom');
    }

    public function test_opening_hours_follow_the_clock_in_kigali(): void
    {
        $this->travelTo('2026-12-07 06:30:00 UTC'); // 08:30 in Kigali
        $this->assertSame('Open until 19:00', Hours::now());
        $this->travelTo('2026-12-07 17:00:00 UTC'); // 19:00 in Kigali
        $this->assertSame('Opens at 08:00', Hours::now());
    }

    public function test_a_hired_driver_takes_one_seat(): void
    {
        $this->get(route('search', $this->trip(['people' => '7', 'driver' => 'yes'])))
            ->assertSee('Safari Land Cruiser')->assertDontSee('Toyota Prado');
    }

    public function test_search_explains_wrong_dates(): void
    {
        $this->get(route('search', $this->trip(['pickup_date' => '2020-01-01'])))->assertSee('Pickup must be later than now');
        $this->get(route('search', $this->trip(['return_date' => today()->toDateString()])))->assertSee('Return must be after pickup');
        $this->get(route('search', $this->trip(['pickup_time' => '03:00'])))->assertSee('Choose a time between 08:00 and 19:00');
        $this->get('/search?people[]=1&pickup_date=nonsense')->assertOk()->assertSee('Choose a pickup date');
    }

    public function test_a_vehicle_without_a_price_is_never_free(): void
    {
        foreach (['kingo-minibus'] as $slug) {
            $this->get(route('vehicle', ['vehicle' => $slug] + $this->trip()))->assertOk()
                ->assertSee('Price on request')->assertSee('Book this car')->assertDontSee('$0');
        }
        $this->get(route('vehicle', ['vehicle' => 'prado']))->assertSee('$100 per day')->assertSee('Check dates and book')->assertSee(route('book', 'prado'));
    }

    /** The rate sheet, and africar.rw for the RAV4 and LC300: dollars per day before VAT, gearbox and drive. */
    public function test_the_fleet_matches_the_rate_sheet(): void
    {
        $sheet = [
            'swift' => [35, 'Automatic, 2WD'], 'fronx' => [50, 'Automatic, 2WD'], 'vitara' => [50, 'Automatic, 4WD'],
            'grand-vitara' => [60, 'Automatic, 4WD'],
            'prado' => [100, 'Automatic, 4WD'], 'prado-2025' => [110, 'Automatic, 4WD'], 'safari-car' => [130, 'Manual, 4WD'], 'rav4' => [60, 'Automatic'], 'lc300' => [140, 'Automatic'],
        ];
        $this->assertCount(count($sheet), Vehicle::active()->whereNotNull('daily_price_usd')->get());
        foreach ($sheet as $slug => [$price, $drive]) {
            $vehicle = Vehicle::firstWhere('slug', $slug);
            $this->assertSame([(float) $price, $drive], [(float) $vehicle->daily_price_usd, $vehicle->driveLabel()], $slug);
            $this->get(route('vehicle', $vehicle))->assertSee("$$price per day + VAT")->assertSee('Third-party insurance')->assertDontSee('Comprehensive');
        }
    }

    /** The cars on africar.rw on 17 December 2026. Dzire and Corolla Cross are on the rate sheet only, so they are hidden. */
    public function test_the_public_fleet_is_the_fleet_of_africar_rw(): void
    {
        $live = ['kingo-minibus', 'lc300', 'fronx', 'swift', 'rav4', 'vitara', 'grand-vitara', 'prado-2025', 'prado', 'safari-car'];
        $this->assertEqualsCanonicalizing($live, Vehicle::active()->pluck('slug')->all());
        $home = $this->get('/')->assertOk();
        foreach (['dzire', 'corolla-cross'] as $slug) {
            $this->get('/fleet/'.$slug)->assertNotFound();
            $home->assertDontSee(route('vehicle', $slug));
        }
        $home->assertDontSee('Suzuki Dzire')->assertDontSee('Toyota Corolla Cross');
    }

    public function test_hidden_vehicles_cannot_be_opened(): void
    {
        Vehicle::where('slug', 'prado')->update(['is_active' => false]);
        $this->get('/fleet/prado')->assertNotFound();
    }

    public function test_every_photo_has_its_files_and_licence(): void
    {
        foreach (config('photos') as $name => $photo) {
            $this->assertNotEmpty($photo['licence'], $name);
            foreach ($photo['widths'] as $width) {
                $this->assertFileExists(public_path("{$photo['file']}-$width.webp"));
            }
        }
    }

    /** The demonstration cars (Land Cruiser 200, Defender, F-150, Bronco, Yaris) are not AFRICAR cars and are gone. */
    public function test_only_africar_cars_are_shown(): void
    {
        $this->get('/showroom')->assertRedirect('/#showroom');
        $this->get('/showroom/land-cruiser')->assertRedirect('/#showroom');
        $pages = ['/', '/photo-credits', '/fleet/prado-2025', '/fleet/prado-2025/showroom', '/search'];
        foreach ($pages as $url) {
            foreach (['Land Cruiser 200', 'Defender', 'F-150', 'Bronco', 'Yaris', 'demonstration', 'Demonstration'] as $word) {
                $this->get($url)->assertOk()->assertDontSee($word, false);
            }
        }
        $this->get('/')->assertSee(route('vehicle.showroom', 'prado-2025'))->assertSee('Safari Land Cruisers from the AFRICAR fleet');
        $this->assertFileDoesNotExist(public_path('assets/showroom'));
        $this->assertFileDoesNotExist(public_path('assets/film'));
    }

    public function test_every_vehicle_has_a_showroom_that_is_honest_about_missing_views(): void
    {
        foreach (Vehicle::active()->get() as $vehicle) {
            $this->get(route('vehicle.showroom', $vehicle))->assertOk()->assertSee($vehicle->name)
                ->assertSee('Not yet')->assertSee($vehicle->priceLabel())->assertDontSee('not in the AFRICAR fleet');
        }
        Vehicle::where('slug', 'prado')->update(['is_active' => false]);
        $this->get('/fleet/prado/showroom')->assertNotFound();
    }

    public function test_the_showroom_keeps_the_chosen_dates(): void
    {
        $this->get(route('vehicle.showroom', ['vehicle' => 'prado'] + $this->trip(['people' => '6'])))
            ->assertSee('people=6')->assertSee('value="6"', false);
    }

    public function test_every_showroom_file_exists(): void
    {
        $this->assertIsArray(config('showroom.vehicles')); // empty until AFRICAR's cars are photographed
        foreach (config('showroom.vehicles') as $car) {
            foreach ($car['exterior']['rings'] ?? [] as $ring) {
                foreach ($car['exterior']['widths'] as $width) {
                    $this->assertCount($car['exterior']['count'], glob(public_path("{$ring['path']}/$width/*.webp")), $ring['name']);
                }
            }
            foreach ($car['interior'] ?? [] as $view) {
                foreach ($view['widths'] as $width) {
                    // A real panorama is exactly twice as wide as it is high
                    [$w, $h] = getimagesize(public_path("{$view['file']}-$width.webp"));
                    $this->assertSame([$width, $width / 2], [$w, $h], $view['name']);
                }
                foreach ($view['spots'] as $spot) {
                    $this->assertTrue(isset($spot['text']) || isset($car['interior'][$spot['view']]), $spot['name']);
                }
            }
            foreach ($car['photos'] ?? [] as $photo) {
                foreach ($photo['widths'] as $width) {
                    $this->assertFileExists(public_path("{$photo['file']}-$width.webp"));
                }
            }
            $files = [...array_values($car['video']['files'] ?? []), $car['video']['poster'] ?? null, $car['model']['file'] ?? null, $car['model']['light'] ?? null, $car['model']['shadow'] ?? null];
            foreach (array_filter($files) as $file) {
                $this->assertFileExists(public_path($file));
            }
        }
    }
}
