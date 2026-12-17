<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    public const JOURNEYS = [
        'city' => 'City',
        'family' => 'Family',
        'upcountry' => 'Upcountry',
        'safari' => 'Safari',
        'group' => 'Group',
    ];

    protected $guarded = [];

    protected $casts = ['photos' => 'array', 'is_active' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * How many cars of this model are out at the busiest moment between two times.
     * Two short bookings after each other need one car, so this is not just a count.
     */
    public function mostOutBetween($from, $to): int
    {
        $bookings = $this->bookings()->outBetween($from, $to)->get();
        $moments = $bookings->pluck('pickup_at')->push($from)->filter(fn ($moment) => $moment >= $from);

        return $moments->max(fn ($moment) => $bookings->where('pickup_at', '<=', $moment)->where('return_at', '>', $moment)->count());
    }

    /** True or false, or null while AFRICAR has not told us how many cars of this model it has. */
    public function isFree($from, $to): ?bool
    {
        return $this->units === null ? null : $this->mostOutBetween($from, $to) < $this->units;
    }

    /** Only a confirmed price may be booked online. A missing price never means free. */
    public function hasPrice(): bool
    {
        return $this->daily_price_usd > 0;
    }

    public function priceLabel(): string
    {
        return $this->hasPrice() ? '$'.(float) $this->daily_price_usd.' per day + VAT' : 'Price on request';
    }

    /** "5 seats", or "5 to 7 seats" when some cars of this model have more than others. */
    public function seatsLabel(): string
    {
        return ($this->seats_from ? "{$this->seats_from} to " : '').$this->seats.' seats';
    }

    /** "Automatic, 4WD" */
    public function driveLabel(): string
    {
        return $this->transmission.($this->drive ? ", {$this->drive}" : '');
    }
}
