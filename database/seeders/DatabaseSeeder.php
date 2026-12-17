<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

/*
| Price, years, seats, gearbox, drive and fuel: AFRICAR's own rate sheet "Vehicles and rates". Prices are per day, before VAT.
| Bags: the booking form on africar.rw, read on 7 December 2026.
| RAV4 and LC300 are not on the rate sheet. Their prices come from the fleet page of africar.rw ($60 and $140). The Kingo minibus has no price anywhere, so it is "Price on request".
| Dzire and Corolla Cross are on the rate sheet but not in the list of cars on africar.rw (checked 17 December 2026), so they start hidden.
| Staff can show them again with one tick at /staff/fleet.
*/
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            // slug, name, years, category, journey, seats from, seats, bags, gearbox, drive, fuel, price, summary, photos
            ['swift', 'Suzuki Swift', '2022 to 2023', 'Compact', 'city', null, 5, 2, 'Automatic', '2WD', 'Petrol', 35, 'A small automatic that parks easily in Kigali.', ['swift', 'own-city-cars']],
            ['dzire', 'Suzuki Dzire', '2024', 'Compact sedan', 'city', null, 5, 4, 'Automatic', '2WD', 'Mild hybrid', 40, 'A city sedan with a separate boot for luggage.', ['dzire', 'own-city-cars']],
            ['fronx', 'Suzuki Fronx', '2023', 'Compact crossover', 'city', null, 5, 2, 'Automatic', '2WD', 'Petrol', 50, 'A compact crossover for town and weekends away.', ['fronx', 'own-suvs']],
            ['vitara', 'Suzuki Vitara', '2022', 'Compact SUV', 'family', null, 5, 3, 'Automatic', '4WD', 'Petrol', 50, 'A compact SUV with four-wheel drive and space for five.', ['vitara', 'own-suvs']],
            ['grand-vitara', 'Suzuki Grand Vitara', '2023 to 2024', 'Compact SUV', 'family', null, 5, 3, 'Automatic', '4WD', 'Mild hybrid', 60, 'A roomier Suzuki SUV for longer drives.', ['grand-vitara', 'own-suvs', 'own-city-cars']],
            ['corolla-cross', 'Toyota Corolla Cross', '2023 to 2024', 'Compact SUV', 'family', null, 5, 3, 'Automatic', '4WD', 'Mild hybrid', 60, 'A family SUV that is as easy to drive as a car.', ['corolla-cross', 'own-suvs']],
            ['rav4', 'Toyota RAV4 2018', '2018', 'Compact 4x4 SUV', 'upcountry', null, 5, 3, 'Automatic', null, 'Petrol', 60, 'A compact SUV for trips beyond the city.', ['rav4']],
            ['prado', 'Toyota Prado', '2019 to 2023', 'Large 4x4 SUV', 'upcountry', 5, 7, 4, 'Automatic', '4WD', 'Diesel', 100, 'Four-wheel drive and up to seven seats for long days on the road.', ['prado', 'prado-rear', 'own-prados', 'own-prado-row']],
            ['prado-2025', 'Toyota Prado 2025', '2025', 'Large 4x4 SUV', 'upcountry', 5, 7, 4, 'Automatic', '4WD', 'Diesel', 110, 'The newest Prado, with four-wheel drive and up to seven seats.', ['prado-2025', 'own-prado-2025', 'own-prado-2025-inside']],
            ['lc300', 'Toyota LC300 2022', '2022', 'Large 4x4 SUV', 'upcountry', null, 7, 4, 'Automatic', null, 'Petrol', 140, 'A full-size Land Cruiser with seven seats.', ['lc300']],
            ['safari-car', 'Safari Land Cruiser', '2019 to 2025', 'Safari vehicle', 'safari', null, 8, 8, 'Manual', '4WD', 'Diesel', 130, 'Eight seats, four-wheel drive and room for eight bags, ready for the parks.', ['safari', 'own-safari']],
            ['kingo-minibus', 'Kingo Electric Minibus', null, 'Minibus', 'group', null, 18, 4, 'Automatic', null, 'Electric', null, 'Eighteen seats and electric power for groups.', []],
        ];

        $hidden = ['dzire', 'corolla-cross'];
        $columns = ['slug', 'name', 'years', 'category', 'journey', 'seats_from', 'seats', 'bags', 'transmission', 'drive', 'fuel', 'daily_price_usd', 'summary', 'photos'];
        foreach ($vehicles as $order => $row) {
            $vehicle = array_combine($columns, $row);
            if (Vehicle::where('slug', $vehicle['slug'])->exists()) {
                unset($vehicle['daily_price_usd']); // staff change prices and visibility at /staff/fleet
            } else {
                $vehicle['is_active'] = ! in_array($vehicle['slug'], $hidden);
            }
            Vehicle::updateOrCreate(['slug' => $vehicle['slug']], $vehicle + ['sort_order' => $order]);
        }
    }
}
