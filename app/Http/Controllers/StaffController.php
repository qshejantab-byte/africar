<?php

namespace App\Http\Controllers;

use App\Mail\BookingMail;
use App\Models\Booking;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** AFRICAR's side: answer requests, see which cars are out, and keep prices and numbers of cars right. */
class StaffController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|string', 'password' => 'required|string']);
        if (! Auth::attempt($data)) {
            return back()->withInput(['email' => $data['email']])->withErrors(['email' => 'This email address and password do not match.']);
        }
        $request->session()->regenerate();

        return redirect()->intended(route('staff'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('staff.login');
    }

    public function bookings(Request $request)
    {
        $lists = [
            'new' => ['Waiting for an answer', fn ($query) => $query->where('status', 'requested')->orderBy('pickup_at')],
            'confirmed' => ['Confirmed', fn ($query) => $query->where('status', 'confirmed')->where('return_at', '>=', now())->orderBy('pickup_at')],
            'closed' => ['Past and closed', fn ($query) => $query->where(fn ($q) => $q->whereIn('status', ['declined', 'cancelled'])->orWhere('return_at', '<', now()))->where('status', '!=', 'requested')->latest('pickup_at')],
        ];
        $list = in_array($request->query('list'), array_keys($lists), true) ? $request->query('list') : 'new';

        return view('staff.bookings', [
            'lists' => array_map(fn ($entry) => $entry[0], $lists),
            'list' => $list,
            'waiting' => Booking::where('status', 'requested')->count(),
            'bookings' => $lists[$list][1](Booking::with('vehicle'))->paginate(20)->withQueryString(),
        ]);
    }

    /** Confirm or decline. The vehicle is locked meanwhile, so two people cannot give the same car away. */
    public function answer(Request $request, Booking $booking)
    {
        $data = $request->validateWithBag("booking$booking->id", [
            'status' => ['required', Rule::in(['confirmed', 'declined'])],
            'total_usd' => 'nullable|required_if:status,confirmed|numeric|min:1|max:1000000',
            'deposit_usd' => 'nullable|numeric|min:0|max:1000000',
            'answer' => 'nullable|string|max:1000',
        ], ['total_usd.*' => 'Enter the total price before you confirm.', 'deposit_usd.*' => 'Enter the deposit as a number.']);

        $problem = DB::transaction(function () use ($booking, $data, $request) {
            $vehicle = Vehicle::lockForUpdate()->find($booking->vehicle_id);
            Booking::lockForUpdate()->find($booking->id); // the customer may be cancelling right now
            $booking->refresh();
            if ($booking->status !== 'requested') {
                return "This request is already {$booking->status}.";
            }
            // As long as nobody has entered how many cars there are, we count on one
            if ($data['status'] === 'confirmed' && $vehicle->mostOutBetween($booking->pickup_at, $booking->return_at) >= ($vehicle->units ?? 1)) {
                return $vehicle->units === null
                    ? "Another {$vehicle->name} booking is confirmed for these dates. If AFRICAR has more than one, enter the number under Cars and prices first."
                    : "Every {$vehicle->name} is out on these dates.";
            }
            $booking->update(($data['status'] === 'declined' ? ['total_usd' => null, 'deposit_usd' => null] : []) + $data + ['answered_by' => $request->user()->id, 'answered_at' => now()]);
        });
        if ($problem) {
            return back()->withInput()->withErrors(['status' => $problem], "booking$booking->id");
        }
        BookingMail::toCustomer($booking);

        return back()->with('done', "{$booking->reference} is {$booking->status}. ".(BookingMail::reallySends() ? "We emailed {$booking->name}." : "Email is not set up yet, so tell {$booking->name} yourself."));
    }

    /** For a confirmed booking that does not go ahead. The car is free again. */
    public function cancel(Booking $booking)
    {
        if (Booking::whereKey($booking->id)->where('status', 'confirmed')->update(['status' => 'cancelled'])) {
            BookingMail::toCustomer($booking->refresh());
        }

        return back()->with('done', "{$booking->reference} is cancelled and the car is free again.");
    }

    /** Four weeks, one row for each model. */
    public function calendar(Request $request)
    {
        $from = rescue(fn () => today()->parse((string) $request->query('from', 'today'))->startOfDay(), today(), false);
        $to = $from->copy()->addDays(28);

        return view('staff.calendar', [
            'from' => $from,
            'to' => $to,
            'vehicles' => Vehicle::active()->with(['bookings' => fn ($query) => $query->outBetween($from, $to)->orderBy('pickup_at')])->get(),
        ]);
    }

    public function fleet()
    {
        return view('staff.fleet', ['vehicles' => Vehicle::orderBy('sort_order')->get()]);
    }

    public function updateVehicle(Request $request, Vehicle $vehicle)
    {
        $data = $request->validateWithBag($vehicle->slug, [
            'daily_price_usd' => 'nullable|numeric|min:1|max:10000',
            'units' => 'nullable|integer|min:0|max:500',
            'is_active' => 'boolean',
        ], ['daily_price_usd.*' => 'Enter a price above 0, or leave it empty.', 'units.*' => 'Enter a whole number, or leave it empty.']);
        $vehicle->update(['is_active' => $request->boolean('is_active')] + $data);

        return back()->with('done', "{$vehicle->name} is saved.");
    }
}
