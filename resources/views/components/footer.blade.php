{{-- Rwanda at dawn, from real heights: the northernmost line of hills is the furthest away. Places stand where they really are. --}}
@php
    $lines = array_keys(config('hills'));
    // name, degrees east, line of hills, where the name leads
    $places = [
        ['Volcanoes', 29.46, '1.48', null],
        ['Akagera', 30.74, '1.945', route('home').'#akagera'],
        ['Kivu Belt', 29.37, '2.12', route('home').'#kivu-belt'],
        ['Nyungwe', 29.43, '2.48', route('home').'#nyungwe'],
        ['AFRICAR', 30.06, '1.945', config('africar.map_url')],
    ];
    $left = fn ($east) => ($east - 29.22) / 1.68;
    $height = fn ($line, $east) => 1 - (config('hills')[$line][(int) round($left($east) * 199)] - 1250) / 2200;
@endphp
<footer class="site-footer">
    <div class="footer-call">
        <p>{{ \App\Support\Hours::now() }}, every day. Call, write or come by.</p>
        <a class="display" href="tel:{{ str_replace(' ', '', config('africar.phone')) }}">{{ config('africar.phone') }}</a>
        <p><a class="lane" href="https://wa.me/{{ config('africar.whatsapp') }}">WhatsApp</a> <a class="lane" href="mailto:{{ config('africar.email') }}">{{ config('africar.email') }}</a> @foreach (config('africar.social') as $name => $url) <a class="lane" href="{{ $url }}">{{ $name }}</a>@endforeach</p>
    </div>

    <div class="relief">
        @foreach ($lines as $i => $line)
            <x-hills :line="$line" class="relief-line" :n="$i" style="--n:{{ $i }}" />
        @endforeach
        @foreach ($places as [$name, $east, $line, $link])
            <p @class(['relief-place', 'relief-home' => $name === 'AFRICAR']) style="--n:{{ array_search($line, $lines) }}; --x:{{ round($left($east), 3) }}; --y:{{ round($height($line, $east), 3) }}">
                @if ($link)<a href="{{ $link }}">{{ $name }}@if ($name === 'AFRICAR')<small>{{ config('africar.street') }}</small>@endif</a>@else<span>{{ $name }}</span>@endif
            </p>
        @endforeach
    </div>

    <div class="footer-ground">
        <img src="{{ asset('assets/brand/africar-logo-white.webp') }}" width="480" height="194" alt="AFRICAR, Going beyond adventure" loading="lazy">
        <nav aria-label="Footer">
            <a href="{{ route('home') }}#fleet">Fleet</a>
            <a href="{{ route('home') }}#showroom">Showroom</a>
            <a href="{{ route('home') }}#africar">About AFRICAR</a>
            <a href="{{ route('booking.find') }}">Your booking</a>
            <a href="{{ config('africar.terms_url') }}">Terms and conditions</a>
            <a href="{{ config('africar.privacy_url') }}">Privacy policy</a>
            <a href="{{ route('credits') }}">Photo credits</a>
        </nav>
        <p>Photos marked "from the AFRICAR fleet" show our own cars. Until each car is photographed, its large picture shows the same model, and says so. Landscape captions name the place where the photo was really taken.</p>
    </div>
</footer>
