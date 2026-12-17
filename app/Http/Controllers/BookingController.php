<?php

namespace App\Http\Controllers;

use App\Mail\BookingMail;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Support\Quote;
use App\Support\Trip;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** The customer's side: fill in the form, send it, and follow it on a private page. */
class BookingController extends Controller
{
    public function create(Request $request, Vehicle $vehicle)
    {
        abort_unless($vehicle->is_active, 404);

        $input = $request->only(Trip::FIELDS);
        $errors = $input ? Trip::validator($input)->errors() : null;
        $ready = $input && $errors->isEmpty();
        $trip = $ready ? new Trip($input) : new Trip(array_filter($input, 'is_string') + Trip::default()->values);

        return view('book', [
            'vehicle' => $vehicle,
            'trip' => $trip,
            'tripErrors' => $errors,
            'problem' => $ready ? $this->problem($vehicle, $trip) : 'dates',
            'quote' => $ready ? new Quote($vehicle, $trip, (array) old('extras', [])) : null,
            'formKey' => old('form_key', (string) Str::uuid()),
        ]);
    }

    public function store(Request $request, Vehicle $vehicle)
    {
        abort_unless($vehicle->is_active && config('africar.bookings_open'), 404);

        $tripInput = $request->only(Trip::FIELDS);
        $back = route('book', ['vehicle' => $vehicle] + array_filter($tripInput, 'is_string'));
        if (Trip::validator($tripInput)->fails() || $this->problem($vehicle, $trip = new Trip($tripInput))) {
            return redirect($back)->withInput(); // the page explains what is wrong
        }

        $rules = [
            'form_key' => 'required|uuid',
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:150',
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ()\-.]{8,}$/'],
            'note' => 'nullable|string|max:1000',
            'agree' => 'accepted',
            'website' => 'prohibited', // people cannot see this field, only robots fill it in
        ];
        foreach (Quote::extras($trip) as $key => $extra) {
            $rules["extras.$key"] = [($extra['required'] ?? false) ? 'required' : 'nullable', Rule::in(array_keys($extra['options']))];
        }
        $data = validator($request->all(), $rules, [
            'name.*' => 'Enter your name.',
            'email.*' => 'Enter an email address, such as name@example.com.',
            'phone.*' => 'Enter a phone number with the country code, such as +250 788 000 000.',
            'note.max' => 'Keep the note shorter than 1,000 characters.',
            'agree.*' => 'Tick the box to accept the terms.',
            'extras.driver.*' => 'Choose where you need the driver.',
            'extras.*.*' => 'Choose one of the options.',
        ]);
        if ($data->fails()) {
            return redirect($back)->withErrors($data)->withInput();
        }
        $data = $data->validated();

        $quote = new Quote($vehicle, $trip, $data['extras'] ?? []);
        try {
            $booking = $vehicle->bookings()->create([
                'form_key' => $data['form_key'],
                'pickup_at' => $trip->pickup(), 'return_at' => $trip->return(),
                'people' => $trip->values['people'], 'with_driver' => $trip->withDriver(),
                'price_lines' => $quote->lines, 'estimate_usd' => $quote->total,
                'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'], 'note' => $data['note'] ?? null,
            ]);
        } catch (UniqueConstraintViolationException $error) {
            // Sent twice, for example with a double click: show the one we have
            return redirect()->route('booking', Booking::where('form_key', $data['form_key'])->firstOr(fn () => throw $error));
        }
        $booking->refresh();
        BookingMail::toCustomer($booking);
        BookingMail::toStaff($booking);

        return redirect()->route('booking', $booking);
    }

    public function show(Booking $booking)
    {
        return view('booking', ['booking' => $booking->load('vehicle')]);
    }

    /** A request can be taken back online. A confirmed car needs a call, because the cancellation terms apply. */
    public function cancel(Booking $booking)
    {
        if (Booking::whereKey($booking->id)->where('status', 'requested')->update(['status' => 'cancelled'])) {
            $booking->refresh();
            BookingMail::toCustomer($booking);
            BookingMail::toStaff($booking);
        }

        return redirect()->route('booking', $booking);
    }

    /** For the calendar on your phone. */
    public function calendar(Booking $booking)
    {
        abort_unless($booking->status === 'confirmed', 404);
        $utc = fn ($time) => $time->utc()->format('Ymd\THis\Z');
        $text = fn ($words) => addcslashes($words, ',;\\');

        return response(implode("\r\n", [
            'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//AFRICAR//Booking//EN', 'BEGIN:VEVENT',
            "UID:{$booking->reference}@africar.rw", 'DTSTAMP:'.$utc(now()),
            'DTSTART:'.$utc($booking->pickup_at), 'DTEND:'.$utc($booking->return_at),
            'SUMMARY:'.$text("{$booking->vehicle->name}, {$booking->reference}"),
            'LOCATION:'.$text('AFRICAR, '.config('africar.address')), 'URL:'.route('booking', $booking),
            'END:VEVENT', 'END:VCALENDAR', '',
        ]), 200, ['Content-Type' => 'text/calendar; charset=utf-8', 'Content-Disposition' => "attachment; filename=\"{$booking->reference}.ics\""]);
    }

    /** "Your booking" in the footer, for people who lost their link. */
    public function find(Request $request)
    {
        $data = $request->validate(['reference' => 'required|string|max:20', 'email' => 'required|string|max:150']);
        $reference = strtoupper(trim($data['reference']));
        $booking = Booking::where('reference', str_starts_with($reference, 'AFR-') ? $reference : "AFR-$reference")->where('email', trim($data['email']))->first();

        return $booking
            ? redirect()->route('booking', $booking)
            : back()->withInput()->withErrors(['reference' => 'We have no booking with this number and email address. Check both, or call us.']);
    }

    /** Why this vehicle cannot be booked for this trip, or null. */
    private function problem(Vehicle $vehicle, Trip $trip): ?string
    {
        return match (true) {
            $trip->seatsNeeded() > $vehicle->seats => 'seats',
            $vehicle->isFree($trip->pickup(), $trip->return()) === false => 'taken',
            default => null,
        };
    }
}
