<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Support\Showroom;
use App\Support\Trip;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('home', ['vehicles' => Vehicle::active()->get(), 'trip' => Trip::default()]);
    }

    /** Vehicles with enough seats. Cars that are out on these dates come last, see Vehicle::isFree(). */
    public function search(Request $request)
    {
        $input = $request->only(Trip::FIELDS);
        $errors = Trip::validator($input)->errors();
        $trip = new Trip(array_filter($input, 'is_string') + Trip::default()->values);

        $vehicles = $errors->isEmpty()
            ? Vehicle::active()->where('seats', '>=', $trip->seatsNeeded())->get()
                ->each(fn ($vehicle) => $vehicle->free = $vehicle->isFree($trip->pickup(), $trip->return()))
                ->sortBy(fn ($vehicle) => $vehicle->free === false)
            : collect();

        return view('search', ['trip' => $trip, 'vehicles' => $vehicles, 'tripErrors' => $errors]);
    }

    public function vehicle(Request $request, Vehicle $vehicle)
    {
        abort_unless($vehicle->is_active, 404);

        // Dates are optional here. Wrong ones are ignored and the form shows defaults.
        $input = $request->only(Trip::FIELDS);
        $chosen = Trip::validator($input)->passes();

        return view('vehicle', [
            'vehicle' => $vehicle,
            'trip' => $chosen ? new Trip($input) : Trip::default(),
            'tripChosen' => $chosen,
            'others' => Vehicle::where('is_active', true)->whereKeyNot($vehicle->id)
                ->orderByRaw('journey = ? desc', [$vehicle->journey])->orderBy('sort_order')->limit(3)->get(),
        ]);
    }

    /** The 360° showroom of one AFRICAR vehicle. */
    public function showroom(Request $request, Vehicle $vehicle)
    {
        abort_unless($vehicle->is_active, 404);

        $input = $request->only(Trip::FIELDS);
        $chosen = Trip::validator($input)->passes();

        return view('showroom', [
            'vehicle' => $vehicle,
            'media' => Showroom::media($vehicle),
            'trip' => $chosen ? new Trip($input) : Trip::default(),
            'query' => $chosen ? $input : [],
        ]);
    }
}
