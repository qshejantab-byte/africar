<?php

namespace App\Support;

use App\Models\Vehicle;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Support\Facades\Validator;

/** The dates and people a visitor searches for. All times are Kigali time. */
class Trip
{
    public const FIELDS = ['pickup_date', 'pickup_time', 'return_date', 'return_time', 'people', 'driver'];

    public function __construct(public array $values) {}

    public static function default(): self
    {
        return new self([
            'pickup_date' => today()->addDay()->toDateString(), 'pickup_time' => '10:00',
            'return_date' => today()->addDays(4)->toDateString(), 'return_time' => '10:00',
            'people' => '2', 'driver' => 'no',
        ]);
    }

    /** Pickup times every 30 minutes while the office is open. */
    public static function times(): array
    {
        $times = [];
        for ($minutes = 8 * 60; $minutes <= 19 * 60; $minutes += 30) {
            $times[] = sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
        }

        return $times;
    }

    public static function validator(array $input): ValidatorContract
    {
        $times = implode(',', self::times());

        return Validator::make($input, [
            'pickup_date' => 'required|date_format:Y-m-d',
            'pickup_time' => "required|in:$times",
            'return_date' => 'required|date_format:Y-m-d',
            'return_time' => "required|in:$times",
            'people' => 'required|integer|between:1,18',
            'driver' => 'required|in:yes,no',
        ], [
            'pickup_date.*' => 'Choose a pickup date.',
            'return_date.*' => 'Choose a return date.',
            '*_time.*' => 'Choose a time between 08:00 and 19:00.',
            'people.*' => 'Choose between 1 and 18 people.',
            'driver.*' => 'Choose whether you need a driver.',
        ])->after(function ($validator) use ($input) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $trip = new self($input);
            if ($trip->pickup()->isPast()) {
                $validator->errors()->add('pickup_date', 'Pickup must be later than now, Kigali time.');
            }
            if ($trip->return()->lte($trip->pickup())) {
                $validator->errors()->add('return_date', 'Return must be after pickup.');
            }
        });
    }

    public function pickup(): CarbonImmutable
    {
        return CarbonImmutable::parse($this->values['pickup_date'].' '.$this->values['pickup_time']);
    }

    public function return(): CarbonImmutable
    {
        return CarbonImmutable::parse($this->values['return_date'].' '.$this->values['return_time']);
    }

    /** Every 24 hours that begin count as a day. AFRICAR confirms the rule for late returns. */
    public function days(): int
    {
        return max(1, (int) ceil($this->pickup()->diffInMinutes($this->return()) / 1440));
    }

    public function withDriver(): bool
    {
        return $this->values['driver'] === 'yes';
    }

    /** A hired driver needs a seat too. */
    public function seatsNeeded(): int
    {
        return (int) $this->values['people'] + ($this->withDriver() ? 1 : 0);
    }

    public function whatsappUrl(?Vehicle $vehicle = null): string
    {
        $message = 'Hello AFRICAR, I would like to rent '.($vehicle ? "the {$vehicle->name}" : 'a car')
            ." from {$this->pickup()->format('j M Y, H:i')} to {$this->return()->format('j M Y, H:i')}"
            ." for {$this->values['people']} people, ".($this->withDriver() ? 'with a driver' : 'self-drive')
            .'. Is it available, and what is the total price?';

        return 'https://wa.me/'.config('africar.whatsapp').'?text='.rawurlencode($message);
    }
}
