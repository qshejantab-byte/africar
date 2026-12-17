@extends('staff.frame')
@section('title', $lists[$list])
@section('page')
    <div class="desk-head">
        <h1>{{ $lists[$list] }}</h1>
        <nav aria-label="Lists">
            @foreach ($lists as $key => $name)<a href="{{ route('staff', ['list' => $key]) }}" @if ($key === $list) aria-current="page" @endif>{{ $name }}@if ($key === 'new' && $waiting) <b>{{ $waiting }}</b>@endif</a>@endforeach
        </nav>
    </div>

    @forelse ($bookings as $booking)
        @php($bag = $errors->getBag("booking$booking->id"))
        <article class="request" id="{{ $booking->reference }}" aria-labelledby="{{ $booking->reference }}-title">
            <div class="request-trip">
                <h2 id="{{ $booking->reference }}-title">{{ $booking->vehicle->name }}</h2>
                <x-trip-line :from="$booking->pickup_at" :to="$booking->return_at" :days="$booking->days()" />
                <p>{{ $booking->people }} {{ Str::plural('person', $booking->people) }}, {{ $booking->with_driver ? 'with a driver' : 'self-drive' }}</p>
            </div>
            <div class="request-who">
                <p><strong>{{ $booking->name }}</strong></p>
                <p><a href="tel:{{ preg_replace('/[^+0-9]/', '', $booking->phone) }}">{{ $booking->phone }}</a></p>
                <p><a href="mailto:{{ $booking->email }}?subject={{ $booking->reference }}">{{ $booking->email }}</a></p>
                @if ($booking->note)<p class="request-note">{{ $booking->note }}</p>@endif
                <p class="small"><a href="{{ route('booking', $booking) }}">{{ $booking->reference }}</a>, sent {{ $booking->created_at->format('j M, H:i') }}</p>
            </div>
            <div class="request-answer">
                <x-price-lines :lines="$booking->price_lines" :total="$booking->total_usd ?? $booking->estimate_usd" :label="$booking->total_usd ? 'Confirmed total' : 'Estimate shown to the customer'" :days="$booking->days()" />
                @if ($booking->status === 'requested')
                    <form action="{{ route('staff.answer', $booking) }}" method="post">
                        @csrf
                        @foreach ($bag->all() as $message)<p class="field-error" role="alert">{{ $message }}</p>@endforeach
                        @php($keep = fn ($field, $else) => $bag->any() ? old($field) : $else)
                        <div class="request-money">
                            <label>Total with VAT, USD <input name="total_usd" type="number" step="0.01" min="1" value="{{ $keep('total_usd', $booking->estimate_usd) }}"></label>
                            <label>Deposit, USD <input name="deposit_usd" type="number" step="0.01" min="0" value="{{ $keep('deposit_usd', null) }}"></label>
                        </div>
                        <label>Message to the customer <textarea name="answer" rows="2" maxlength="1000">{{ $keep('answer', null) }}</textarea></label>
                        <div class="request-buttons"><button class="button" name="status" value="confirmed">Confirm the car</button><button class="button button-quiet" name="status" value="declined">Decline</button></div>
                    </form>
                @else
                    <p>{{ ucfirst($booking->status) }}{{ $booking->answered_at ? ' '.$booking->answered_at->format('j M, H:i') : '' }}@if ($booking->deposit_usd !== null), deposit {{ App\Support\Quote::money($booking->deposit_usd) }}@endif</p>
                    @if ($booking->answer)<p class="request-note">{{ $booking->answer }}</p>@endif
                    @if ($booking->status === 'confirmed' && $booking->return_at->isFuture())
                        <details><summary class="lane">Cancel this booking</summary><form action="{{ route('staff.cancel', $booking) }}" method="post">@csrf<p>The customer is told and the car is free again.</p><button class="button button-quiet">Yes, cancel it</button></form></details>
                    @endif
                @endif
            </div>
        </article>
    @empty
        <p class="desk-empty">{{ ['new' => 'Nothing to answer. New requests appear here.', 'confirmed' => 'No confirmed bookings ahead.', 'closed' => 'No past or closed bookings yet.'][$list] }}</p>
    @endforelse

    @if ($bookings->hasPages())
        <nav class="desk-pages" aria-label="Pages">@if ($url = $bookings->previousPageUrl())<a class="lane" href="{{ $url }}">Previous</a>@endif <span>Page {{ $bookings->currentPage() }} of {{ $bookings->lastPage() }}</span> @if ($url = $bookings->nextPageUrl())<a class="lane" href="{{ $url }}">Next</a>@endif</nav>
    @endif
@endsection
