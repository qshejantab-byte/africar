@php
    // Each road pairs a real photo of the place with a vehicle from the database.
    // line and east place it on Rwanda's hills (config/hills.php), as in the footer. faces: the way the car in its picture points.
    // camera: how the photo moves while the scene is on screen.
    $bySlug = $vehicles->keyBy('slug');
    $roads = array_values(array_filter([
        ['photo' => 'kigali-night', 'place' => 'Kigali', 'text' => 'Steep streets, short hops, tight parking. Start small.', 'car' => $bySlug->get('swift'), 'faces' => 'left',
            'from' => 'Our office is on '.config('africar.street'), 'line' => '1.945', 'east' => 30.06, 'camera' => 'push'],
        ['photo' => 'kivu-belt', 'place' => 'Kivu Belt', 'text' => 'Smooth tarmac above the lake, and one long bend after another.', 'car' => $bySlug->get('vitara'), 'faces' => 'left',
            'from' => 'About 3 hours by road from Kigali', 'line' => '2.12', 'east' => 29.37, 'camera' => 'pan'],
        ['photo' => 'nyungwe-road', 'place' => 'Nyungwe', 'text' => 'The road goes into the forest and the weather changes with it.', 'car' => $bySlug->get('prado-2025'), 'faces' => 'left',
            'from' => 'About 5 hours by road from Kigali', 'line' => '2.48', 'east' => 29.43, 'camera' => 'dolly'],
        ['photo' => 'akagera', 'place' => 'Akagera', 'text' => 'Dirt tracks and open grassland. Slow down, they live here.', 'car' => $bySlug->get('safari-car'), 'faces' => 'right',
            'from' => 'About 2½ hours by road from Kigali', 'line' => '1.945', 'east' => 30.74, 'camera' => 'approach'],
    ], fn ($road) => $road['car']));
    // The ground of each scene is its line of hills. cut drops the empty sky above the highest hill; the pin stands where the place is.
    $roads = array_map(function ($road) {
        $heights = config('hills')[$road['line']];
        $y = fn ($metres) => 100 - ($metres - 1250) / 22; // as drawn by <x-hills>
        $road['cut'] = max(0, floor($y(max($heights))) - 4);
        $i = (int) round(($road['east'] - 29.22) / 1.68 * 199);
        $ground = $y(($heights[max($i - 1, 0)] + 6 * $heights[$i] + $heights[min($i + 1, 199)]) / 8); // where the drawn curve passes
        $road['pin'] = ['x' => round($i / 199, 4), 'y' => round(($ground - $road['cut']) / (100 - $road['cut']), 4)];

        return $road;
    }, $roads);

    // The showroom opens with the cars AFRICAR photographs first (docs/SHOT_LIST.md), each shown in its own photo.
    $ownPhoto = fn ($car) => collect($car->photos)->first(fn ($name) => config("photos.$name.temporary") === false);
    $roomCars = collect(['prado-2025', 'prado', 'safari-car', 'grand-vitara', 'swift'])->map(fn ($slug) => $bySlug->get($slug))->filter();
    $modes = [
        'exterior' => ['Exterior 360°', 'Walk all the way round'],
        'interior' => ['Interior 360°', 'Try every seat'],
        'video' => ['360° video', 'Ride along on the road'],
        'photos' => ['Photos', 'Every car, from every side'],
    ];
@endphp
<x-layout title="AFRICAR | Car rental in Rwanda, self-drive or with a driver"
    description="Rent a car in Kigali, from city cars to 4x4s and safari vehicles. Drive yourself or travel with a driver."
    :styles="['home']" header="dark">
    <x-slot:head>
        <script type="module" src="{{ asset('js/home.js') }}?v={{ filemtime(public_path('js/home.js')) }}"></script>
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org', '@type' => 'AutoRental', 'name' => 'AFRICAR', 'url' => route('home'),
            'telephone' => config('africar.phone'), 'email' => config('africar.email'),
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => config('africar.street'), 'addressLocality' => 'Kigali', 'addressCountry' => 'RW'],
            'foundingDate' => '2008', 'sameAs' => array_values(config('africar.social')),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    </x-slot:head>

    {{-- First screen: AFRICAR's own safari Land Cruisers. The headline answers the Driving choice in the form: the chosen half is lit. --}}
    <section class="hero">
        <figure class="hero-photo">
            <x-photo name="own-safari" sizes="100vw" alt="" eager />
            <figcaption class="caption">{{ config('photos.own-safari.caption') }}</figcaption>
        </figure>
        <h1><span class="self">Drive yourself,</span> <span class="driven">or be driven.</span></h1>
        <p class="hero-lead">Car rental in Kigali, for every road in Rwanda.</p>
        <x-trip-form :trip="$trip" />
    </section>

    <section class="roads" id="roads" aria-labelledby="roads-title">
        <h2 class="visually-hidden" id="roads-title">Roads in Rwanda and the cars that suit them</h2>
        @foreach ($roads as $road)
            {{-- Each road is two screens tall and its scene sticks for the second: the next scene rises over it. --}}
            <article class="road camera-{{ $road['camera'] }} faces-{{ $road['faces'] }}" id="{{ Str::slug($road['place']) }}" aria-labelledby="road-{{ $loop->index }}">
                <div class="road-scene">
                    <div class="road-frame">
                        <x-photo :name="$road['photo']" class="road-photo" sizes="100vw" />
                        @if ($road['camera'] === 'dolly')<span class="road-mist"></span>@endif
                    </div>
                    <p class="road-place caption">{{ config("photos.{$road['photo']}.place") }}</p>
                    <div class="road-copy">
                        <p class="road-from">{{ $road['from'] }}</p>
                        <h3 id="road-{{ $loop->index }}"><span class="visually-hidden">{{ $road['place'] }}</span><span class="road-name" aria-hidden="true">@php($n = 0)@foreach (explode(' ', $road['place']) as $word)<span class="word">@foreach (mb_str_split($word) as $letter)<span style="--i:{{ $n++ }}">{{ $letter }}</span>@endforeach</span> @endforeach</span></h3>
                        <p class="road-text">{{ $road['text'] }}</p>
                    </div>
                    <div class="road-card">
                        <x-photo :name="$road['car']->photos[0]" class="road-car" sizes="(min-width: 900px) 420px, 46vw" alt="" />
                        <p><strong>{{ $road['car']->name }}</strong> {{ $road['car']->priceLabel() }}</p>
                        <p class="road-note">Similar model pictured</p>
                        <a class="button" href="{{ route('vehicle', $road['car']) }}">See details and book<span class="visually-hidden">, {{ $road['car']->name }}</span></a>
                    </div>
                    <div class="road-ground" aria-hidden="true">
                        <x-hills :line="$road['line']" :from="$road['cut']" class="road-hills" />
                        <span @class(['road-pin', 'pin-low' => $road['pin']['y'] > .5, 'pin-west' => $road['pin']['x'] < .15, 'pin-east' => $road['pin']['x'] > .85]) style="--x:{{ $road['pin']['x'] }}; --y:{{ $road['pin']['y'] }}">{{ $road['place'] }}</span>
                    </div>
                </div>
            </article>
        @endforeach
    </section>

    {{-- The showroom holds AFRICAR's own cars only. Until the 360° views are photographed, each car shows its photos. --}}
    <section class="showroom" id="showroom" aria-labelledby="showroom-title">
        <figure class="showroom-inside">
            <x-photo name="own-prado-2025-inside" sizes="(min-width: 900px) 34vw, 100vw" />
            <figcaption class="caption">{{ config('photos.own-prado-2025-inside.caption') }}</figcaption>
        </figure>
        <div class="showroom-text">
            <h2 id="showroom-title">See it before you take the keys</h2>
            <p>In the 360° showroom you will walk around our cars and sit inside them, from wherever you are. We are photographing the AFRICAR fleet for it now. Until a car's 360° views are ready, its showroom has our photos.</p>
            <ul class="showroom-cars" aria-label="AFRICAR cars in the showroom">
                @foreach ($roomCars as $car)
                    @php($ready = \App\Support\Showroom::ready($car))
                    <li><a href="{{ route('vehicle.showroom', $car) }}">
                        @if ($photo = $ownPhoto($car))<x-photo :name="$photo" sizes="160px" alt="" />@endif
                        <span><strong>{{ $car->name }}</strong><br><span class="small">{{ $ready === ['Photos'] ? 'Photos now, 360° views to come' : implode(', ', $ready) }}</span></span>
                    </a></li>
                @endforeach
            </ul>
            <ul class="showroom-modes" aria-label="What the showroom shows">
                @foreach ($modes as [$name, $text])
                    <li><span class="display">{{ $name }}</span><span>{{ $text }}</span></li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="fleet" id="fleet" aria-labelledby="fleet-title">
        <div class="fleet-head">
            <h2 id="fleet-title">The fleet</h2>
            <p class="small">The large pictures show similar models. Photos of our own cars are on their pages.</p>
            <div class="fleet-arrows"><button type="button" aria-label="Previous car" data-move="-1"></button><button type="button" aria-label="Next car" data-move="1"></button></div>
        </div>
        <ul class="fleet-track" tabindex="0" aria-label="Cars, scroll sideways" data-fleet>
            @foreach ($vehicles as $vehicle)
                <li class="car" id="car-{{ $vehicle->slug }}" style="--letters: {{ max(8, mb_strlen($vehicle->name)) }}">
                    <a href="{{ route('vehicle', $vehicle) }}">
                        <h3>{{ $vehicle->name }}</h3>
                        <span class="car-photo">@if ($vehicle->photos)<x-photo :name="$vehicle->photos[0]" sizes="(min-width: 900px) 62vw, 88vw" alt="" />@else<span>Photo to come</span>@endif</span>
                    </a>
                    <p class="car-facts">
                        <span>{{ $vehicle->seatsLabel() }}</span><span>{{ $vehicle->bags }} bags</span><span>{{ $vehicle->driveLabel() }}</span>
                        <strong>{{ $vehicle->priceLabel() }}</strong>
                    </p>
                    <div class="car-actions">
                        <a class="button" href="{{ route('vehicle', $vehicle) }}">See details and book<span class="visually-hidden">, {{ $vehicle->name }}</span></a>
                        <x-showroom-button :vehicle="$vehicle" />
                    </div>
                </li>
            @endforeach
        </ul>
        <nav class="fleet-index" aria-label="Choose by journey">
            @foreach (\App\Models\Vehicle::JOURNEYS as $key => $label)
                <div>
                    <h3>{{ $label }}</h3>
                    <ul>@foreach ($vehicles->where('journey', $key) as $vehicle)<li><a href="#car-{{ $vehicle->slug }}" data-car>{{ $vehicle->name }}</a></li>@endforeach</ul>
                </div>
            @endforeach
        </nav>
    </section>

    {{-- Who AFRICAR is, with photos of its own cars. The facts come from the company profile. --}}
    <section class="about" id="africar" aria-labelledby="about-title">
        <div class="about-head">
            <h2 id="about-title">On the road since 2008</h2>
            <div>
                <p>AFRICAR has more than 50 vehicles, and 34% of them are hybrid. Our drivers are trained and speak several languages.</p>
                <p>We are licensed and registered with the Rwanda Development Board (RDB) and the Rwanda Utilities Regulatory Authority (RURA).</p>
            </div>
        </div>
        <figure class="about-wide"><x-photo name="own-prados" /><figcaption class="caption">{{ config('photos.own-prados.caption') }}</figcaption></figure>
        <div class="about-more">
            <figure><x-photo name="own-prado-row" sizes="(min-width: 900px) 42vw, 100vw" /><figcaption class="caption">{{ config('photos.own-prado-row.caption') }}</figcaption></figure>
            <ul>
                @foreach (config('africar.services') as $service)
                    <li><h3>{{ $service['name'] }}</h3><p>{{ $service['text'] }}</p>
                        <a class="lane" href="{{ $service['ask'] ? 'https://wa.me/'.config('africar.whatsapp').'?text='.rawurlencode("Hello AFRICAR. {$service['ask']}") : '#search' }}">{{ $service['ask'] ? 'Ask on WhatsApp' : 'Find a car' }}<span class="visually-hidden">, {{ $service['name'] }}</span></a></li>
                @endforeach
            </ul>
        </div>
        <div class="about-clients">
            <h3>Brands that trust us</h3>
            <ul>@foreach (config('africar.clients') as $client)<li>{{ $client }}</li>@endforeach</ul>
        </div>
    </section>

    <section class="renting" id="renting" aria-labelledby="renting-title">
        <div class="renting-head">
            <h2 id="renting-title">Before you drive</h2>
            <p>Search your dates and choose a car. AFRICAR confirms the car, the total and the deposit with you. Then you collect the keys.</p>
            <a class="lane" href="{{ config('africar.terms_url') }}">Read the full terms</a>
        </div>
        <dl>
            <div><dt>Bring</dt><dd>Driving licence, and passport or national ID. An International Driving Permit if your licence is not in English or French</dd></div>
            <div><dt>Come to</dt><dd><a href="{{ config('africar.map_url') }}">{{ config('africar.address') }}</a></dd></div>
            <div><dt>Included</dt><dd>Third-party insurance and 24/7 roadside assistance. Extra cover can be added</dd></div>
            <div><dt>Open</dt><dd>Every day, {{ config('africar.opens') }} to {{ config('africar.closes') }}</dd></div>
            <div><dt>Age</dt><dd>21 or older, with at least 2 years of driving</dd></div>
            <div><dt>Distance</dt><dd>Unlimited within Rwanda, unless your booking says otherwise</dd></div>
            <div><dt>Fuel</dt><dd>Leaves full, returns full</dd></div>
        </dl>
    </section>

    <section class="closing">
        <x-photo name="own-city-cars" sizes="100vw" alt="" />
        <div>
            <h2>The keys are in Kigali.</h2>
            <p class="closing-links"><a class="button" href="#search">Find a car</a> <a class="lane" href="https://wa.me/{{ config('africar.whatsapp') }}">Ask on WhatsApp</a></p>
        </div>
    </section>
</x-layout>
