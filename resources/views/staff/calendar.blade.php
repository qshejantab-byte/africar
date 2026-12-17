@extends('staff.frame')
@section('title', 'Cars out')
@php $left = fn ($time) => max(0, min(28, $from->diffInMinutes($time, false) / 1440)); @endphp
@section('page')
    <div class="desk-head">
        <h1>Cars out</h1>
        <nav aria-label="Weeks">
            <a href="{{ route('staff.calendar', ['from' => $from->copy()->subWeek()->toDateString()]) }}">Earlier</a>
            <a href="{{ route('staff.calendar') }}">Today</a>
            <a href="{{ route('staff.calendar', ['from' => $from->copy()->addWeek()->toDateString()]) }}">Later</a>
        </nav>
    </div>
    <div class="plan" tabindex="0" role="region" aria-label="Confirmed bookings from {{ $from->format('j M') }} to {{ $to->format('j M') }}">
        <div class="plan-days" aria-hidden="true">@for ($i = 0; $i < 28; $i++)@php $day = $from->copy()->addDays($i); @endphp<span @class(['weekend' => $day->isWeekend(), 'today' => $day->isToday()])>{{ $day->format('D')[0] }}<b>{{ $day->format('j') }}</b>{{ $i === 0 || $day->day === 1 ? $day->format('M') : '' }}</span>@endfor</div>
        @foreach ($vehicles as $vehicle)
            @php
                // Bookings that overlap go on separate lines, one line for each car that is out
                $rows = [];
                foreach ($vehicle->bookings as $booking) {
                    for ($row = 0; isset($rows[$row]) && end($rows[$row])->return_at > $booking->pickup_at; $row++);
                    $rows[$row][] = $booking;
                }
            @endphp
            <section class="plan-car">
                <h2>{{ $vehicle->name }}<small>{{ $vehicle->units === null ? 'Number of cars not entered' : $vehicle->units.' '.Str::plural('car', $vehicle->units) }}</small></h2>
                <div class="plan-rows">
                    @forelse ($rows as $row)
                        <div>@foreach ($row as $booking)<a href="{{ route('booking', $booking) }}" style="--from: {{ round($left($booking->pickup_at), 2) }}; --to: {{ round($left($booking->return_at), 2) }}" title="{{ $booking->name }}, {{ $booking->pickup_at->format('j M H:i') }} to {{ $booking->return_at->format('j M H:i') }}">{{ $booking->name }}<span class="visually-hidden">, {{ $booking->pickup_at->format('j M H:i') }} to {{ $booking->return_at->format('j M H:i') }}</span></a>@endforeach</div>
                    @empty
                        <div><span class="visually-hidden">No confirmed bookings</span></div>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
@endsection
