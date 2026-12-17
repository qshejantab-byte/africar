<?php

namespace App\Support;

use App\Models\Vehicle;

/** What a trip costs. Always calculated here on the server, never taken from the browser. */
class Quote
{
    /** Each line is ['name' => 'Toyota Prado', 'price' => 100, 'per' => 'day', 'amount' => 300]. VAT is the last line. */
    public array $lines = [];

    /** With VAT. Empty when the vehicle has no confirmed price: AFRICAR makes the price. */
    public ?float $total = null;

    /** $chosen is what the form sends, for example ['driver' => 'kigali', 'guide' => 'yes']. */
    public function __construct(Vehicle $vehicle, Trip $trip, array $chosen = [])
    {
        if ($vehicle->hasPrice()) {
            $this->add($vehicle->name, (float) $vehicle->daily_price_usd, 'day', $trip->days());
        }
        foreach (self::extras($trip) as $key => $extra) {
            if ($option = $extra['options'][$chosen[$key] ?? ''] ?? null) {
                [$label, $price] = $option;
                $this->add($extra['name'].($label === 'Add' ? '' : ', '.lcfirst($label)), $price, $extra['per'], $trip->days());
            }
        }
        if ($vehicle->hasPrice()) {
            $net = array_sum(array_column($this->lines, 'amount'));
            $vat = round($net * config('africar.vat_percent') / 100, 2);
            $this->lines[] = ['name' => 'VAT', 'price' => config('africar.vat_percent'), 'per' => 'percent', 'amount' => $vat];
            $this->total = round($net + $vat, 2);
        }
    }

    /** The extras that fit this trip. */
    public static function extras(Trip $trip): array
    {
        $for = $trip->withDriver() ? 'driver' : 'self';

        return array_filter(config('extras'), fn ($extra) => ($extra['for'] ?? $for) === $for);
    }

    private function add(string $name, float $price, string $per, int $days): void
    {
        $this->lines[] = ['name' => $name, 'price' => $price, 'per' => $per, 'amount' => $per === 'day' ? $price * $days : $price];
    }

    /** 1250.0 becomes $1,250 and 99.5 becomes $99.50. */
    public static function money(float $amount): string
    {
        return '$'.number_format($amount, fmod($amount, 1) ? 2 : 0);
    }
}
