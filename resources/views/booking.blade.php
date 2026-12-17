@php
    $vehicle = $booking->vehicle;
    $photo = $vehicle->photos[0] ?? null;
    $first = Str::before($booking->name, ' ');
    [$title, $text] = match ($booking->status) {
        'requested' => ["Request sent, $first.", 'AFRICAR now checks the car for your dates. The answer, with the total and the deposit, appears on this page'.(App\Mail\BookingMail::reallySends() ? ' and in your email' : '').'. Keep this link.'],
        'confirmed' => ["It is yours, $first.", 'Your car is confirmed. Come to the office at pickup time and collect the keys.'],
        'declined' => ['Not this one.', 'AFRICAR cannot offer this car for your dates. Other cars may be free.'],
        'cancelled' => ['Cancelled.', 'This booking does not go ahead. You can send a new request at any time.'],
    };
    $step = ['requested' => 1, 'confirmed' => 2][$booking->status] ?? 0;
@endphp
<x-layout :title="$booking->reference.' | AFRICAR'" description="Your AFRICAR booking." :styles="['inner', 'book']" :private="true">
    <div @class(['ticket', 'ticket-off' => ! $step])>
        <header class="ticket-head">
            <p>{{ $booking->reference }}</p>
            <h1>{{ $title }}</h1>
            <p>{{ $text }}</p>
            @if ($booking->answer)<blockquote>{{ $booking->answer }}<footer>AFRICAR, {{ $booking->answered_at->format('j M, H:i') }}</footer></blockquote>@endif
        </header>

        @if ($step)
            {{-- Where it stands, along the hills: the light has come as far as the booking has. --}}
            <div class="ticket-road" style="--way: {{ [1 => '18%', 2 => '50%'][$step] }}">
                <x-hills line="1.945" class="ridge" from="36" /><x-hills line="1.945" class="ridge ridge-way" from="36" />
                <ol>
                    <li @if ($step === 1) aria-current="step" @endif><strong>Sent</strong> {{ $booking->created_at->format('j M, H:i') }}</li>
                    <li @if ($step === 2) aria-current="step" @endif><strong>Confirmed</strong> {{ $booking->answered_at?->format('j M, H:i') ?? 'AFRICAR answers' }}</li>
                    <li><strong>Keys</strong> {{ $booking->pickup_at->format('j M, H:i') }}</li>
                </ol>
            </div>
        @endif

        <div class="ticket-body">
            <aside class="slip" aria-label="Your trip">
                @if ($photo)<x-photo :name="$photo" sizes="(min-width: 900px) 34vw, 70vw" eager alt="" />@endif
                <h2>{{ $vehicle->name }}</h2>
                <x-trip-line :from="$booking->pickup_at" :to="$booking->return_at" :days="$booking->days()" />
                <p class="slip-who">{{ $booking->people }} {{ Str::plural('person', $booking->people) }}, {{ $booking->with_driver ? 'with a driver' : 'self-drive' }}</p>
                <x-price-lines :lines="$booking->price_lines" :total="$booking->total_usd ?? $booking->estimate_usd" :label="$booking->total_usd ? 'Confirmed total with VAT' : 'Estimated total'" :days="$booking->days()" />
                @if ($booking->deposit_usd !== null)<dl class="price-lines"><div><dt>Deposit</dt><dd>{{ App\Support\Quote::money($booking->deposit_usd) }}</dd></div></dl>@endif
            </aside>
            <div class="ticket-text">
                <dl>
                    <div><dt>Booked for</dt><dd>{{ $booking->name }}<br>{{ $booking->phone }}<br>{{ $booking->email }}</dd></div>
                    @if ($booking->note)<div><dt>Your note</dt><dd>{{ $booking->note }}</dd></div>@endif
                    @if ($step)
                        <div><dt>Come to</dt><dd><a href="{{ config('africar.map_url') }}">{{ config('africar.address') }}</a><br>Open every day, {{ config('africar.opens') }} to {{ config('africar.closes') }}</dd></div>
                        <div><dt>Bring</dt><dd>{{ $booking->with_driver ? '' : 'Driving licence, and ' }}{{ $booking->with_driver ? 'Passport' : 'passport' }} or national ID</dd></div>
                    @endif
                </dl>
                <div class="ticket-actions">
                    @if ($booking->status === 'confirmed')<a class="button" href="{{ route('booking.calendar', $booking) }}">Add to calendar</a>@elseif (! $step)<a class="button" href="{{ route('home') }}#search">Find another car</a>@endif
                    <a class="button button-quiet" href="{{ $booking->whatsappUrl() }}">Ask on WhatsApp</a>
                    <button class="button button-quiet" type="button" onclick="print()">Print</button>
                </div>
                @if ($booking->status === 'requested')
                    <details class="ticket-cancel"><summary class="lane">Cancel this request</summary>
                        <form action="{{ route('booking.cancel', $booking) }}" method="post">@csrf<p>AFRICAR stops looking for this car.</p><button class="button button-quiet">Yes, cancel it</button></form></details>
                @elseif ($booking->status === 'confirmed')
                    <p class="small">Plans changed? Call {{ config('africar.phone') }}. The <a href="{{ config('africar.terms_url') }}">cancellation terms</a> apply.</p>
                @endif
            </div>
        </div>
    </div>
</x-layout>
