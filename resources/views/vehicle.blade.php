@php
    $photos = $vehicle->photos;
    $media = \App\Support\Showroom::media($vehicle);
    $room = route('vehicle.showroom', ['vehicle' => $vehicle] + ($tripChosen ? $trip->values : []));
    // What each mode says when it is there, and when it is not there yet
    $modes = [
        'exterior' => ['Walk all the way round', 'Not photographed yet'],
        'interior' => ['Try every seat', 'Not photographed yet'],
        'video' => ['Ride along', 'Not filmed yet'],
        'model' => ['Turn it any way you like', 'No 3D model yet'],
        'photos' => [count($photos).' '.Str::plural('photo', count($photos)), 'Waiting for photos'],
    ];
    $own = collect($photos)->mapWithKeys(fn ($name) => [$name => config("photos.$name")])->where('temporary', false)
        ->map(fn ($photo) => ['ratio' => round($photo['width'] / $photo['height'], 3), 'height' => $photo['height']]);
    $captured = count(array_intersect_key($media, $modes));
@endphp
<x-layout :title="$vehicle->name.' rental in Kigali | AFRICAR'" :description="$vehicle->summary.' '.$vehicle->seatsLabel().', '.lcfirst($vehicle->driveLabel()).'. Rent it in Kigali with AFRICAR.'"
    :styles="['inner']" :image="$photos[0] ?? 'kivu-belt'">

    {{-- First screen: the car in front of its own name, the way into the showroom, and the dates --}}
    <section class="vehicle" style="--letters: {{ max(8, mb_strlen($vehicle->name)) }}">
        <h1>{{ $vehicle->name }}</h1>
        @if ($photos)
            <a class="vehicle-car" href="{{ $room }}" aria-label="Open the showroom for the {{ $vehicle->name }}"><x-photo :name="$photos[0]" sizes="(min-width: 900px) 64vw, 94vw" eager /></a>
        @else
            <p class="vehicle-car">We are waiting for a photo of this vehicle.</p>
        @endif
        <div class="vehicle-text">
            <p>{{ $vehicle->summary }}</p>
            <dl>
                <div><dt>Seats</dt><dd>{{ $vehicle->seats_from ? "{$vehicle->seats_from}–" : '' }}{{ $vehicle->seats }}</dd></div>
                <div><dt>Bags</dt><dd>{{ $vehicle->bags }}</dd></div>
                <div><dt>Gearbox</dt><dd>{{ $vehicle->transmission }}</dd></div>
                @if ($vehicle->drive)<div><dt>Drive</dt><dd>{{ $vehicle->drive }}</dd></div>@endif
            </dl>
        </div>
        <div class="vehicle-room">
            <p class="vehicle-price">{{ $vehicle->priceLabel() }}</p>
            <x-showroom-button :vehicle="$vehicle" :query="$tripChosen ? $trip->values : []" />
            @if ($photos && config("photos.{$photos[0]}.temporary"))<p class="small">Representative photo, not the actual car</p>@endif
        </div>
        <x-trip-form :trip="$trip" :action="route('book', $vehicle)" :button="$tripChosen ? 'Book this car' : 'Check dates and book'" id="dates" />
    </section>

    <section class="look" aria-labelledby="look-title">
        <div class="look-head">
            <h2 id="look-title">Look around it</h2>
            <p>@if ($captured > 1)Outside, inside and on the road. Choose where to start.@else{{ $photos ? 'This car has photos so far.' : 'This car has no pictures yet.' }} The 360° views open here as soon as AFRICAR has photographed it.@endif</p>
        </div>
        <ul>
            @foreach (\App\Support\Showroom::MODES as $mode => $label)
                @php($ready = ! empty($media[$mode]))
                <li>@if ($ready)<a href="{{ "$room#$mode" }}">@else<span class="not-yet">@endif
                    <span class="display">{{ $label }}</span>
                    <span>{{ $modes[$mode][$ready ? 0 : 1] }}</span>
                    @if ($ready)<span class="lane">Open</span></a>@else<span>Coming soon</span></span>@endif
                </li>
            @endforeach
        </ul>
        @if (count($photos) > 1)
            <div class="look-photos">
                @foreach (array_slice($photos, 1) as $photo)
                    @if (config("photos.$photo.temporary"))<a href="{{ $room }}#photos" aria-label="Open the photos"><x-photo :name="$photo" sizes="(min-width: 900px) 66vw, 90vw" /></a>@endif
                @endforeach
                @if ($own->isNotEmpty())
                    {{-- AFRICAR's own photos stand in one row of equal height, never larger than the files are --}}
                    <div class="look-own" style="max-width: {{ round($own->sum('ratio') * $own->min('height')) }}px">
                        @foreach ($own as $photo => $size)
                            <figure style="flex-grow: {{ $size['ratio'] }}"><a href="{{ $room }}#photos" aria-label="Open the photos"><x-photo :name="$photo" sizes="(min-width: 900px) {{ round(88 * $size['ratio'] / $own->sum('ratio')) }}vw, 90vw" /></a><figcaption class="small">{{ config("photos.$photo.caption") }}</figcaption></figure>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </section>

    <section class="details">
        <div>
            <h2>The vehicle</h2>
            <dl>
                <div><dt>Category</dt><dd>{{ $vehicle->category }}</dd></div>
                @if ($vehicle->years)<div><dt>Model years</dt><dd>{{ $vehicle->years }}</dd></div>@endif
                <div><dt>Seats</dt><dd>{{ Str::before($vehicle->seatsLabel(), ' seats') }}, including the driver{{ $vehicle->seats_from ? '. AFRICAR confirms the car that fits your group' : '' }}</dd></div>
                <div><dt>Luggage</dt><dd>{{ $vehicle->bags }} bags</dd></div>
                <div><dt>Gearbox</dt><dd>{{ $vehicle->transmission }}</dd></div>
                @if ($vehicle->drive)<div><dt>Drive</dt><dd>{{ ['4WD' => 'Four-wheel drive', '2WD' => 'Two-wheel drive'][$vehicle->drive] }}</dd></div>@endif
                <div><dt>Fuel</dt><dd>{{ $vehicle->fuel ?? 'To be confirmed by AFRICAR' }}</dd></div>
            </dl>
        </div>
        <div>
            <h2>Renting it</h2>
            <dl>
                <div><dt>Price</dt><dd>{{ $vehicle->hasPrice() ? $vehicle->priceLabel().'. Your total and deposit are confirmed before you pay' : 'On request. AFRICAR will quote the current rate for your dates' }}</dd></div>
                <div><dt>Included</dt><dd>Third-party insurance, regular servicing and 24/7 roadside assistance. Collision damage and theft cover can be added</dd></div>
                <div><dt>Mileage</dt><dd>Unlimited within Rwanda, unless your booking says otherwise</dd></div>
                <div><dt>Fuel policy</dt><dd>Collect full, return full</dd></div>
                <div><dt>Driver's age</dt><dd>21 or older, with at least 2 years of driving</dd></div>
                <div><dt>Deposit</dt><dd>Required at pickup. The amount depends on the vehicle</dd></div>
                <div><dt>Borders</dt><dd>Only with AFRICAR's written approval</dd></div>
            </dl>
            <p class="small">A summary of AFRICAR's <a href="{{ config('africar.terms_url') }}">terms and conditions</a>, which apply in full.</p>
        </div>
    </section>

    <section class="others" aria-labelledby="others-title">
        <h2 id="others-title">Compare with</h2>
        <ul>
            @foreach ($others as $other)
                <li><a href="{{ route('vehicle', ['vehicle' => $other] + ($tripChosen ? $trip->values : [])) }}">
                    @if ($other->photos)<x-photo :name="$other->photos[0]" sizes="(min-width: 700px) 30vw, 70vw" alt="" />@else<span class="no-photo">Photo to come</span>@endif
                    <span class="other-name display">{{ $other->name }}</span><span>{{ $other->seatsLabel() }}, {{ lcfirst($other->priceLabel()) }}</span>
                    <span class="lane">See details and book</span>
                </a></li>
            @endforeach
        </ul>
    </section>

    <div class="book-bar"><span>{{ $vehicle->name }}<br>{{ $vehicle->priceLabel() }}</span>@if ($captured)<a class="book-bar-room" href="{{ $room }}">Showroom</a>@endif<a class="button" href="#dates">Book this car</a></div>
</x-layout>
