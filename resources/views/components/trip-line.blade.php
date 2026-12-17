{{-- Pickup and return as two posts on the hills of Rwanda. --}}
@props(['from', 'to', 'days'])
<div class="trip-line">
    <x-hills line="1.945" class="trip-hills" from="36" />
    <p><span>Pick up</span><strong>{{ $from->format('D j M') }}</strong><span>{{ $from->format('H:i') }}</span></p>
    <p class="trip-days">{{ $days }} {{ Str::plural('day', $days) }}</p>
    <p><span>Return</span><strong>{{ $to->format('D j M') }}</strong><span>{{ $to->format('H:i') }}</span></p>
</div>
