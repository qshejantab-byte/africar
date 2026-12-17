@php
    $photo = $vehicle->photos[0] ?? null;
    $open = config('africar.bookings_open');
@endphp
<x-layout :title="'Book the '.$vehicle->name.' | AFRICAR'" :description="'Send a booking request for the '.$vehicle->name.' in Kigali. You pay nothing now.'" :styles="['inner', 'book']" :image="$photo ?? 'kivu-belt'">
    <x-slot:head><script type="module" src="{{ asset('js/book.js') }}?v={{ filemtime(public_path('js/book.js')) }}"></script></x-slot:head>

    <div class="book">
        <header class="book-head">
            <a class="lane" href="{{ route('vehicle', ['vehicle' => $vehicle] + ($problem === 'dates' ? [] : $trip->values)) }}">Back to the car</a>
            <h1>Book the {{ $vehicle->name }}</h1>
        </header>

        {{-- The slip: what you are about to ask for. It stays in view while you fill in the form. --}}
        <aside class="slip" aria-label="Your trip">
            @if ($photo)<x-photo :name="$photo" sizes="(min-width: 900px) 34vw, 70vw" eager alt="" />@endif
            <h2>{{ $vehicle->name }}</h2>
            @if ($problem !== 'dates')
                <x-trip-line :from="$trip->pickup()" :to="$trip->return()" :days="$trip->days()" />
                <p class="slip-who">{{ $trip->values['people'] }} {{ Str::plural('person', (int) $trip->values['people']) }}, {{ $trip->withDriver() ? 'with a driver' : 'self-drive' }}</p>
                @if ($vehicle->seats_from && $trip->seatsNeeded() > $vehicle->seats_from && ! $problem)<p class="small">Not every {{ $vehicle->name }} has {{ $vehicle->seats }} seats. AFRICAR confirms one with room for all of you.</p>@endif
            @endif
            @if ($quote && ! $problem && $open)
                <x-price-lines :lines="$quote->lines" :total="$quote->total" :days="$trip->days()" data-days="{{ $trip->days() }}" data-fixed="{{ $vehicle->hasPrice() ? $vehicle->daily_price_usd * $trip->days() : '' }}" />
                <p class="small">{{ $vehicle->hasPrice() ? 'An estimate from AFRICAR\'s current rates.' : 'AFRICAR quotes the daily rate for your dates.' }} The final total and the deposit come with the confirmation.</p>
            @endif
        </aside>

        <div class="book-main">
            <details class="book-dates" @if ($problem) open @endif>
                <summary><span class="display">{{ $problem === 'dates' ? 'When do you need it?' : 'Your trip' }}</span><span class="lane">Change dates</span></summary>
                <x-trip-form :trip="$trip" :errors="$tripErrors" :action="route('book', $vehicle)" button="Use these dates" id="dates" />
            </details>

            @if ($problem === 'seats')
                <section class="book-stop"><h2>You need a larger car</h2>
                    <p>This one has {{ $vehicle->seatsLabel() }} and your trip needs {{ $trip->seatsNeeded() }}{{ $trip->withDriver() ? ', including one for the driver' : '' }}.</p>
                    <a class="button" href="{{ route('search', $trip->values) }}">See larger cars</a></section>
            @elseif ($problem === 'taken')
                <section class="book-stop"><h2>Out on these dates</h2>
                    <p>Every {{ $vehicle->name }} is booked between {{ $trip->pickup()->format('j M') }} and {{ $trip->return()->format('j M') }}. Try other dates above, or another car.</p>
                    <a class="button" href="{{ route('search', $trip->values) }}">See other cars for these dates</a></section>
            @elseif (! $problem && ! $open)
                <section class="book-stop"><h2>Ask AFRICAR for this car</h2>
                    <p>Send your dates on WhatsApp. AFRICAR answers with availability, the total and the deposit.</p>
                    <a class="button" href="{{ $trip->whatsappUrl($vehicle) }}">Ask on WhatsApp</a>
                    @if ($vehicle->hasPrice())<p class="small">Prefer to book online? <a href="{{ config('africar.live_booking_url') }}">Use the current AFRICAR booking page</a> and enter your dates again.</p>@endif</section>
            @elseif (! $problem)
                <form class="book-form" action="{{ route('book.send', $vehicle) }}" method="post" data-book>
                    @csrf
                    <input type="hidden" name="form_key" value="{{ $formKey }}">
                    @foreach ($trip->values as $field => $value)<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endforeach
                    <p class="trap" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></p>

                    @if ($errors->any())
                        <div class="book-errors" role="alert" tabindex="-1"><p>Your request is not sent yet.</p>
                            <ul>@foreach ($errors->keys() as $key)<li><a href="#{{ str_replace('.', '-', $key) }}">{{ $errors->first($key) }}</a></li>@endforeach</ul></div>
                    @endif

                    <section aria-labelledby="extras-title">
                        <h2 id="extras-title">{{ $trip->withDriver() ? 'Your driver and extras' : 'Add what you need' }}</h2>
                        @foreach (\App\Support\Quote::extras($trip) as $key => $extra)
                            @php($required = $extra['required'] ?? false)
                            <fieldset class="extra" id="extras-{{ $key }}" @error("extras.$key") aria-describedby="extras-{{ $key }}-error" @enderror>
                                <legend>{{ $extra['name'] }}</legend>
                                <span class="choice">
                                    @foreach (($required ? [] : ['' => ['No', 0]]) + $extra['options'] as $value => [$label, $price])
                                        <label><input type="radio" name="extras[{{ $key }}]" value="{{ $value }}" @checked(old("extras.$key", $required ? null : '') == $value && (old("extras.$key") !== null || ! $required)) @required($required)
                                            @if ($price) data-name="{{ $extra['name'].($label === 'Add' ? '' : ', '.lcfirst($label)) }}" data-price="{{ $price }}" data-per="{{ $extra['per'] }}" @endif><span>{{ $label }}@if ($price) <small>${{ $price }} {{ $extra['per'] === 'day' ? 'a day' : 'once' }}</small>@endif</span></label>
                                    @endforeach
                                </span>
                                @error("extras.$key")<p class="field-error" id="extras-{{ $key }}-error">{{ $message }}</p>@enderror
                            </fieldset>
                        @endforeach
                    </section>

                    <section aria-labelledby="you-title">
                        <h2 id="you-title">Who is it for?</h2>
                        <div class="book-fields">
                            <x-text-field name="name" label="Name" autocomplete="name" required maxlength="100" />
                            <x-text-field name="phone" label="Phone or WhatsApp" type="tel" hint="With the country code, such as +250" autocomplete="tel" required maxlength="30" />
                            <x-text-field name="email" label="Email" type="email" autocomplete="email" required maxlength="150" />
                            <x-text-field name="note" label="Anything AFRICAR should know?" type="textarea" hint="Optional. Your flight, a child seat, where you are going" maxlength="1000" />
                        </div>
                    </section>

                    <section class="book-send">
                        <label class="tick" id="agree"><input type="checkbox" name="agree" value="1" required @checked(old('agree')) @error('agree') aria-invalid="true" aria-describedby="agree-error" @enderror>
                            <span>I accept the <a href="{{ config('africar.terms_url') }}" target="_blank" rel="noopener">terms and conditions</a> and the <a href="{{ config('africar.privacy_url') }}" target="_blank" rel="noopener">privacy policy</a>.@unless ($trip->withDriver()) The driver is 21 or older and has a valid licence.@endunless</span></label>
                        @error('agree')<p class="field-error" id="agree-error">{{ $message }}</p>@enderror
                        <button class="button">Send booking request</button>
                        <p class="small">You pay nothing now. AFRICAR checks the car for your dates and answers with the total and the deposit. <a href="{{ $trip->whatsappUrl($vehicle) }}">Ask on WhatsApp instead</a></p>
                    </section>
                    <p class="book-total" aria-hidden="true">Estimated total <strong>{{ $quote->total === null ? 'On request' : \App\Support\Quote::money($quote->total) }}</strong></p>
                </form>
            @endif
        </div>
    </div>
</x-layout>
