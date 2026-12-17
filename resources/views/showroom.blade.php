{{-- The 360° showroom of one AFRICAR vehicle. Modes that are not captured yet say so. --}}
@php
    $name = $media['name'];
    $file = fn ($path) => asset($path).'?v='.filemtime(public_path($path));
    $back = route('vehicle', ['vehicle' => $vehicle] + $query);
    $missing = [
        'exterior' => 'We have not photographed this car all the way round yet.',
        'interior' => 'We have not made a panorama inside this car yet.',
        'video' => 'We have not filmed this car with a 360° camera yet.',
        'model' => 'There is no 3D model of this car yet.',
        'photos' => 'We are waiting for photos of this car.',
    ];
    $imports = ['imports' => [
        'three' => $file('vendor/three.min.js'),
        'africar/frames' => $file('js/frames.js'),
        'africar/flat' => $file('js/showroom/flat.js'),
        'africar/deep' => $file('js/showroom/deep.js'),
    ]];
    $icons = [
        'closer' => ['Zoom in', 'M10 4v12M4 10h12'],
        'further' => ['Zoom out', 'M4 10h12'],
        'reset' => ['Reset view', 'M5 6.5A6.5 6.5 0 1 1 3.6 11M5 2.5v4h4'],
        'motion' => ['Look around by moving your device', 'M7 3h6v14H7zM3.5 7c-1 2-1 4 0 6M16.5 7c1 2 1 4 0 6'],
        'full' => ['Full screen', 'M3 7.5V3h4.5M12.5 3H17v4.5M17 12.5V17h-4.5M7.5 17H3v-4.5'],
    ];
@endphp
<x-layout :title="$name.' in the 360° showroom | AFRICAR'" :description="'Look around the '.$name.', outside and inside, in the AFRICAR 360° showroom.'" :styles="['showroom']" :bare="true">
    <x-slot:head>
        <script type="importmap">{!! json_encode($imports, JSON_UNESCAPED_SLASHES) !!}</script>
        <script type="application/json" id="showroom-media">{!! json_encode(['base' => rtrim(asset(''), '/'), 'media' => $media], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
        <script type="module" src="{{ $file('js/showroom.js') }}"></script>
    </x-slot:head>

    <header class="room-top">
        <a class="room-close" href="{{ $back }}"><i aria-hidden="true"></i><span>Back to the car</span></a>
        <div class="room-name">
            <h1>{{ $name }}</h1>
            @if ($media['notice'] ?? null)<p>{{ $media['notice'] }}</p>@endif
        </div>
        <div class="room-book">
            <span>{{ $vehicle->priceLabel() }}</span>
            <a class="button" href="{{ $back }}#dates" data-booking>Check dates</a>
        </div>
    </header>

    <div class="stage changing" tabindex="0" role="group" aria-label="{{ $name }}" aria-describedby="stage-help"></div>
    <p class="visually-hidden" id="stage-help">Drag to look around. With a keyboard: arrow keys to turn, plus and minus to zoom, 0 to reset, F for full screen.</p>
    <p class="hint" aria-hidden="true">Drag to look around</p>
    <div class="spots"></div>

    <div class="room-message failed" hidden>
        <p class="display">This view did not load.</p>
        <p>Your connection may have dropped, or this device cannot show 3D pictures.</p>
        <p><button class="lane" type="button" data-retry>Try again</button> <button class="lane" type="button" data-mode="photos">See the photos</button></p>
    </div>
    @foreach ($missing as $mode => $text)
        <div class="room-message missing" data-for="{{ $mode }}" hidden>
            <p class="display">{{ $text }}</p>
            <p>AFRICAR is photographing its cars now. This view opens here as soon as it is ready.</p>
            @if (! empty($media['photos']) && $mode !== 'photos')<button class="lane" type="button" data-mode="photos">See the photos</button>@endif
        </div>
    @endforeach
    <div class="spot-note" hidden><h2></h2><p></p><button type="button" class="lane">Close</button></div>
    <p class="status" role="status"></p>
    <div class="load" aria-hidden="true"></div>

    <div class="controls" role="group" aria-label="Controls" hidden>
        @foreach ($icons as $do => [$label, $path])
            <button type="button" data-do="{{ $do }}" aria-label="{{ $label }}" title="{{ $label }}"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $path }}" /></svg></button>
        @endforeach
    </div>

    <div class="room-end">
        <div class="film-bar" hidden>
            <button type="button" aria-label="Play"><i aria-hidden="true"></i></button>
            <input type="range" min="0" max="1000" value="0" aria-label="Position in the film">
        </div>
        <div class="views" role="group" aria-label="Viewpoints" hidden></div>
        <div class="heading" aria-hidden="true" hidden><span></span><span></span><span></span><span></span></div>
        <p class="notice" aria-live="polite"></p>
        <div class="modes" role="group" aria-label="Ways to look at this car">
            @foreach (\App\Support\Showroom::MODES as $mode => $label)
                <button type="button" data-mode="{{ $mode }}" aria-pressed="false"><span>{{ $label }}</span>@empty($media[$mode]) <small>Not yet</small>@endempty</button>
            @endforeach
        </div>
    </div>

    <dialog class="booking" aria-labelledby="booking-title">
        <button type="button" class="room-close" data-close><i aria-hidden="true"></i><span>Keep looking</span></button>
        <h2 id="booking-title">{{ $vehicle->name }}</h2>
        <dl>
            <div><dt>Price</dt><dd>{{ $vehicle->priceLabel() }}</dd></div>
            <div><dt>Seats</dt><dd>{{ Str::before($vehicle->seatsLabel(), ' seats') }}</dd></div>
            <div><dt>Luggage</dt><dd>{{ $vehicle->bags }} bags</dd></div>
            <div><dt>Gearbox</dt><dd>{{ $vehicle->driveLabel() }}</dd></div>
            <div><dt>Included</dt><dd>Third-party insurance and 24/7 roadside assistance</dd></div>
            <div><dt>Mileage</dt><dd>Unlimited within Rwanda</dd></div>
            <div><dt>Fuel policy</dt><dd>Collect full, return full</dd></div>
        </dl>
        <x-trip-form :trip="$trip" :action="route('book', $vehicle)" button="Book this car" id="dates" />
        <p class="small">Next you send AFRICAR your request. You pay nothing now.</p>
    </dialog>

    <noscript>
        <div class="plain-photos">
            <p>The 360° showroom needs JavaScript. These are the photos.</p>
            @foreach ($media['photos'] ?? [] as $photo)<img src="{{ asset($photo['file'].'-'.max($photo['widths']).'.webp') }}" alt="{{ $photo['name'] }}" loading="lazy">@endforeach
        </div>
    </noscript>
</x-layout>
