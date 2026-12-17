<?php

namespace App\Models;

use App\Support\Quote;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/** A customer's request. It becomes a booking when AFRICAR confirms it. */
class Booking extends Model
{
    protected $guarded = [];

    protected $casts = [
        'pickup_at' => 'immutable_datetime', 'return_at' => 'immutable_datetime', 'answered_at' => 'immutable_datetime',
        'with_driver' => 'boolean', 'price_lines' => 'array',
        'estimate_usd' => 'float', 'total_usd' => 'float', 'deposit_usd' => 'float',
    ];

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            $booking->token = Str::random(40);
            // Easy to read out loud: no 0, O, 1, I or L
            do {
                $booking->reference = 'AFR-'.substr(str_shuffle(str_repeat('23456789ABCDEFGHJKMNPQRSTUVWXYZ', 3)), 0, 5);
            } while (static::where('reference', $booking->reference)->exists());
        });
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** Confirmed bookings that need the car at some moment between the two times. */
    public function scopeOutBetween(Builder $query, $from, $to): void
    {
        $query->where('status', 'confirmed')->where('pickup_at', '<', $to)->where('return_at', '>', $from);
    }

    public function days(): int
    {
        return (int) ceil($this->pickup_at->diffInMinutes($this->return_at) / 1440);
    }

    /** The confirmed total, or the estimate until then. */
    public function priceLabel(): string
    {
        $price = $this->total_usd ?? $this->estimate_usd;

        return $price === null ? 'AFRICAR sends you the price' : Quote::money($price);
    }

    public function whatsappUrl(): string
    {
        return 'https://wa.me/'.config('africar.whatsapp').'?text='.rawurlencode("Hello AFRICAR, this is about my booking {$this->reference}, {$this->vehicle->name}, {$this->pickup_at->format('j M Y')}.");
    }
}
