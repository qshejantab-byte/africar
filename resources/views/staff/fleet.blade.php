@extends('staff.frame')
@section('title', 'Cars and prices')
@section('page')
    <div class="desk-head"><h1>Cars and prices</h1>
        <p>Changes show on the website at once. Prices are before VAT. Without a price the website says "Price on request". Without a number of cars it does not say whether a car is free.</p></div>
    <ul class="desk-fleet">
        @foreach ($vehicles as $vehicle)
            @php($bag = $errors->getBag($vehicle->slug))
            <li><form action="{{ route('staff.vehicle', $vehicle) }}" method="post">
                @csrf
                @if ($vehicle->photos)<x-photo :name="$vehicle->photos[0]" sizes="160px" alt="" />@else<span></span>@endif
                <h2>{{ $vehicle->name }}<small>{{ $vehicle->years ? "$vehicle->years, " : '' }}{{ $vehicle->seatsLabel() }}</small></h2>
                <label>USD per day <input name="daily_price_usd" type="number" step="0.01" min="1" value="{{ $bag->any() ? old('daily_price_usd') : $vehicle->daily_price_usd }}"></label>
                <label>Number of cars <input name="units" type="number" min="0" max="500" value="{{ $bag->any() ? old('units') : $vehicle->units }}"></label>
                <label class="tick"><input name="is_active" type="checkbox" value="1" @checked($vehicle->is_active)><span>On the website</span></label>
                <button class="button button-quiet">Save<span class="visually-hidden"> {{ $vehicle->name }}</span></button>
                @foreach ($bag->all() as $message)<p class="field-error" role="alert">{{ $message }}</p>@endforeach
            </form></li>
        @endforeach
    </ul>
@endsection
