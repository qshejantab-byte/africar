<x-layout title="Cars for your trip | AFRICAR" description="Compare AFRICAR vehicles with enough seats for your trip." :styles="['inner']">
    <section class="results">
        <h1>{{ $tripErrors->isEmpty() ? 'Cars for your trip' : 'Check your dates' }}</h1>
        <x-trip-form :trip="$trip" :errors="$tripErrors" button="Update search" />

        @if ($tripErrors->isEmpty())
            <p class="results-note">
                {{ $vehicles->count() }} {{ Str::plural('model', $vehicles->count()) }} with at least {{ $trip->seatsNeeded() }} {{ Str::plural('seat', $trip->seatsNeeded()) }}{{ $trip->withDriver() ? ', including one for the driver' : '' }}.
                {{ config('africar.bookings_open') ? 'Send a request and AFRICAR confirms the car with you.' : 'AFRICAR confirms availability with you.' }} Photos are representative.
            </p>
            @if ($vehicles->isEmpty())
                <p>No single vehicle has that many seats. <a href="{{ $trip->whatsappUrl() }}">Ask on WhatsApp</a> about using two vehicles.</p>
            @endif
            <ul class="result-list">
                @foreach ($vehicles as $vehicle)
                    <li @class(['out' => $vehicle->free === false])>
                        @if ($vehicle->photos)<x-photo :name="$vehicle->photos[0]" sizes="(min-width: 768px) 34vw, 90vw" />@else<span class="no-photo">Photo to come</span>@endif
                        <div>
                            <h2><a href="{{ route('vehicle', ['vehicle' => $vehicle] + $trip->values) }}">{{ $vehicle->name }}</a></h2>
                            <p>{{ $vehicle->seatsLabel() }}, {{ $vehicle->bags }} bags, {{ lcfirst($vehicle->driveLabel()) }}</p>
                            @if ($vehicle->free === false)<p class="result-out">Out on these dates</p>@endif
                            <a class="button" href="{{ route('vehicle', ['vehicle' => $vehicle] + $trip->values) }}">See details and book<span class="visually-hidden">, {{ $vehicle->name }}</span></a>
                        </div>
                        <div class="result-side">
                            <p class="result-price">{{ $vehicle->priceLabel() }}</p>
                            <x-showroom-button :vehicle="$vehicle" :query="$trip->values" />
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-layout>
