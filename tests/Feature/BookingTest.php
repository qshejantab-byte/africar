<?php

namespace Tests\Feature;

use App\Mail\BookingMail;
use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use App\Support\Quote;
use App\Support\Trip;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->travelTo('2026-12-08 09:00:00');
    }

    private function trip(array $changes = []): array
    {
        return $changes + Trip::default()->values;
    }

    /** What the booking form sends for a Prado, three days, self-drive. */
    private function form(array $changes = []): array
    {
        return $changes + $this->trip() + [
            'form_key' => (string) Str::uuid(), 'name' => 'Test Customer', 'email' => 'customer@example.com',
            'phone' => '+250 788 000 000', 'note' => '', 'agree' => '1', 'website' => '', 'extras' => ['guide' => 'yes'],
        ];
    }

    private function book(string $slug = 'prado', array $changes = []): Booking
    {
        $this->post("/fleet/$slug/book", $this->form($changes))->assertSessionHasNoErrors();

        return Booking::latest('id')->first();
    }

    private function confirm(Booking $booking, array $changes = [])
    {
        return $this->actingAs(User::factory()->create())->from('/staff')
            ->post(route('staff.answer', $booking), $changes + ['status' => 'confirmed', 'total_usd' => '450', 'deposit_usd' => '100', 'answer' => 'See you soon.']);
    }

    public function test_the_form_opens_for_every_vehicle_and_shows_the_estimate(): void
    {
        foreach (Vehicle::active()->get() as $vehicle) {
            $this->get(route('book', ['vehicle' => $vehicle] + $this->trip()))->assertOk()->assertSee('Send booking request')->assertDontSee('$0');
        }
        $this->get(route('book', ['vehicle' => 'prado'] + $this->trip()))->assertSee('$100 x 3 days')->assertSee('$300')->assertSee('VAT, 18%')->assertSee('$54')->assertSee('$354');
        $this->get(route('book', ['vehicle' => 'kingo-minibus'] + $this->trip()))->assertSee('On request');
        $this->get('/fleet/prado/book')->assertOk()->assertSee('When do you need it?')->assertDontSee('Send booking request');
    }

    public function test_a_request_is_saved_with_the_price_from_the_server(): void
    {
        $booking = $this->book(changes: ['estimate_usd' => '1', 'total_usd' => '1', 'status' => 'confirmed']);
        $this->assertSame('requested', $booking->status);
        $this->assertNull($booking->total_usd);
        $this->assertEquals((300 + 150) * 1.18, $booking->estimate_usd);
        $this->get(route('booking', $booking))->assertOk()->assertSee('Request sent, Test.')->assertSee($booking->reference)->assertSee('$531')->assertSee('noindex');
        Mail::assertSent(BookingMail::class, fn ($mail) => ! $mail->forStaff && $mail->hasTo('customer@example.com'));
        Mail::assertSent(BookingMail::class, fn ($mail) => $mail->forStaff && $mail->hasTo(config('africar.email')));
        $this->assertStringContainsString($booking->reference, (new BookingMail($booking))->render());
    }

    public function test_a_car_without_a_price_gets_no_invented_total(): void
    {
        $booking = $this->book('kingo-minibus');
        $this->assertNull($booking->estimate_usd);
        $this->get(route('booking', $booking))->assertSee('On request')->assertDontSee('$0');
    }

    public function test_days_and_extras_add_up(): void
    {
        $prado = Vehicle::firstWhere('slug', 'prado');
        $late = new Trip($this->trip(['return_time' => '10:30', 'driver' => 'yes']));
        $this->assertSame(4, $late->days()); // half an hour into the fourth day
        $this->assertSame((4 * 100 + 4 * 25 + 50) * 1.18, (new Quote($prado, $late, ['driver' => 'outside', 'transfer' => 'kigali', 'second' => 'yes']))->total);
        $this->assertSame(1, (new Trip($this->trip(['return_date' => today()->addDay()->toDateString(), 'return_time' => '12:00'])))->days());
    }

    public function test_a_group_that_needs_the_larger_prado_is_told_so(): void
    {
        $this->get(route('book', ['vehicle' => 'prado'] + $this->trip(['people' => '7'])))->assertSee('Not every Toyota Prado has 7 seats')->assertSee('Send booking request');
        $this->get(route('book', ['vehicle' => 'prado'] + $this->trip(['people' => '5'])))->assertDontSee('Not every Toyota Prado');
    }

    public function test_sending_twice_makes_one_booking(): void
    {
        $form = $this->form();
        $first = $this->post('/fleet/prado/book', $form)->headers->get('Location');
        $this->post('/fleet/prado/book', $form)->assertRedirect($first);
        $this->assertSame(1, Booking::count());
        Mail::assertSentCount(2);
    }

    public function test_mistakes_are_explained_and_nothing_is_saved(): void
    {
        $bad = ['name' => '', 'email' => 'nobody', 'phone' => '12', 'agree' => null];
        $this->post('/fleet/prado/book', $this->form($bad))->assertSessionHasErrors(array_keys($bad));
        $this->post('/fleet/prado/book', $this->form(['driver' => 'yes']))->assertSessionHasErrors('extras.driver');
        $this->post('/fleet/prado/book', $this->form(['extras' => ['guide' => 'free']]))->assertSessionHasErrors('extras.guide');
        $this->post('/fleet/prado/book', $this->form(['extras' => 'text', 'name' => ['a']]))->assertSessionHasErrors('name');
        $this->post('/fleet/prado/book', $this->form(['website' => 'spam']))->assertSessionHasErrors('website');
        $this->followingRedirects()->post('/fleet/prado/book', $this->form(['people' => '8']))->assertSee('You need a larger car');
        $this->followingRedirects()->post('/fleet/prado/book', $this->form(['pickup_date' => '2026-12-01']))->assertSee('Pickup must be later than now');
        $this->assertSame(0, Booking::count());
        Mail::assertNothingSent();
    }

    public function test_staff_confirm_and_the_customer_sees_it(): void
    {
        $booking = $this->book();
        $this->get(route('booking.calendar', $booking))->assertNotFound();
        $this->confirm($booking, ['total_usd' => ''])->assertSessionHasErrorsIn("booking$booking->id", 'total_usd');
        $this->confirm($booking)->assertSessionHas('done');
        $this->get(route('booking', $booking))->assertSee('It is yours, Test.')->assertSee('Confirmed total')->assertSee('$100')->assertSee('See you soon.');
        $this->get(route('booking.calendar', $booking))->assertOk()->assertSee('DTSTART:20261209T080000Z'); // 10:00 in Kigali
        Mail::assertSent(BookingMail::class, fn ($mail) => str_starts_with($mail->envelope()->subject, 'Your car is confirmed'));
        $this->confirm($booking, ['status' => 'declined'])->assertSessionHasErrorsIn("booking$booking->id", 'status'); // answered already
        $this->assertSame('confirmed', $booking->fresh()->status);
    }

    public function test_the_same_car_is_never_confirmed_twice(): void
    {
        Vehicle::where('slug', 'prado')->update(['units' => 1]);
        [$first, $second] = [$this->book(), $this->book()]; // a request alone does not block the car
        $this->confirm($first);
        $this->confirm($second)->assertSessionHasErrorsIn("booking$second->id", 'status');
        $this->assertSame('requested', $second->fresh()->status);

        $this->get(route('book', ['vehicle' => 'prado'] + $this->trip()))->assertSee('Out on these dates')->assertDontSee('Send booking request');
        $this->get(route('search', $this->trip()))->assertSee('Out on these dates');
        $this->post('/fleet/prado/book', $this->form());
        $this->assertSame(2, Booking::count());

        // Free again from the moment it comes back, with a second car, or after a cancellation
        $next = $this->trip(['pickup_date' => '2026-12-12', 'return_date' => '2026-12-14']);
        $this->get(route('book', ['vehicle' => 'prado'] + $next))->assertSee('Send booking request');
        $this->post(route('staff.cancel', $first));
        $this->confirm($second)->assertSessionHas('done');
        Vehicle::where('slug', 'prado')->update(['units' => 2]);
        $this->get(route('book', ['vehicle' => 'prado'] + $this->trip()))->assertSee('Send booking request');
    }

    public function test_an_unknown_number_of_cars_never_claims_to_be_free_or_out(): void
    {
        $this->confirm($this->book());
        $this->get(route('search', $this->trip()))->assertDontSee('Out on these dates');
        $second = $this->book();
        $this->confirm($second)->assertSessionHasErrorsIn("booking$second->id", 'status');
    }

    public function test_the_customer_can_take_a_request_back_but_not_a_confirmed_car(): void
    {
        $booking = $this->book();
        $this->post(route('booking.cancel', $booking))->assertRedirect(route('booking', $booking));
        $this->assertSame('cancelled', $booking->fresh()->status);
        $this->confirm($booking)->assertSessionHasErrorsIn("booking$booking->id", 'status');

        $this->confirm($confirmed = $this->book());
        $this->post(route('booking.cancel', $confirmed));
        $this->assertSame('confirmed', $confirmed->fresh()->status);
    }

    public function test_a_booking_is_found_only_with_number_and_email(): void
    {
        $booking = $this->book();
        $number = strtolower(Str::after($booking->reference, 'AFR-'));
        $this->post('/your-booking', ['reference' => $number, 'email' => 'customer@example.com'])->assertRedirect(route('booking', $booking));
        $this->post('/your-booking', ['reference' => $booking->reference, 'email' => 'other@example.com'])->assertSessionHasErrors('reference');
        $this->get("/booking/{$booking->id}")->assertNotFound();
        $this->get("/booking/{$booking->reference}")->assertNotFound();
    }

    public function test_the_desk_is_only_for_staff(): void
    {
        $booking = $this->book();
        foreach (['/staff', '/staff/calendar', '/staff/fleet'] as $page) {
            $this->get($page)->assertRedirect('/staff/login');
        }
        $this->post(route('staff.answer', $booking), ['status' => 'confirmed', 'total_usd' => 1])->assertRedirect('/staff/login');
        $this->assertSame('requested', $booking->fresh()->status);

        $user = User::factory()->create(['password' => 'a-long-password']);
        $this->post('/staff/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/staff/login', ['email' => $user->email, 'password' => 'a-long-password'])->assertRedirect();
        $this->get('/staff')->assertOk()->assertSee('Test Customer')->assertSee($booking->reference);
        $this->confirm($booking);
        $this->get('/staff?list=confirmed')->assertOk()->assertSee('Cancel this booking');
        $this->get('/staff?list=closed')->assertOk();
        $this->get('/staff?list[]=x')->assertOk();
        $this->get('/staff/calendar')->assertOk()->assertSee('Test Customer');
        $this->get('/staff/calendar?from=nonsense')->assertOk();
    }

    public function test_staff_change_prices_and_a_new_seed_keeps_them(): void
    {
        $this->actingAs(User::factory()->create())->get('/staff/fleet')->assertOk()->assertSee('Toyota LC300 2022');
        $this->post('/staff/fleet/lc300', ['daily_price_usd' => '180', 'units' => '2', 'is_active' => '1'])->assertSessionHas('done');
        $this->post('/staff/fleet/prado', ['daily_price_usd' => '0', 'is_active' => '1'])->assertSessionHasErrorsIn('prado', 'daily_price_usd');
        $this->seed();
        $this->get('/fleet/lc300')->assertSee('$180 per day');
        $this->assertSame(2, (int) Vehicle::firstWhere('slug', 'lc300')->units);
    }

    public function test_when_bookings_are_closed_the_page_points_to_the_current_ways(): void
    {
        config(['africar.bookings_open' => false]);
        $this->get(route('book', ['vehicle' => 'prado'] + $this->trip()))->assertSee('Ask on WhatsApp')->assertSee(config('africar.live_booking_url'))->assertDontSee('Send booking request');
        $this->get(route('book', ['vehicle' => 'kingo-minibus'] + $this->trip()))->assertSee('Ask on WhatsApp')->assertDontSee(config('africar.live_booking_url'));
        $this->post('/fleet/prado/book', $this->form())->assertNotFound();
        $this->assertSame(0, Booking::count());
    }
}
