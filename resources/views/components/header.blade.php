{{-- The lower edge of the header is Rwanda from Lake Kivu to Akagera, and the logo stands at Kigali.
     The light on that line shows how far down the page you are (site.js sets --way). --}}
@props(['dark'])
<header @class(['site-header', 'site-header-dark' => $dark])>
    <x-hills line="1.945" class="ridge" sky from="36" />
    <x-hills line="1.945" class="ridge ridge-way" sky from="36" />

    <button class="menu-button" type="button" aria-expanded="false" aria-controls="site-nav"><i aria-hidden="true"></i><span>Menu</span></button>
    <nav class="site-nav" id="site-nav" aria-label="Main">
        <a href="{{ route('home') }}#roads" style="--i:0">Roads</a>
        <a href="{{ route('home') }}#showroom" data-part="showroom" style="--i:1">Showroom</a>
        <a href="{{ route('home') }}#fleet" style="--i:2">Fleet</a>
        <a href="{{ route('home') }}#renting" style="--i:3">How to rent</a>
        <a class="nav-extra" href="{{ route('home') }}#africar" style="--i:4">About AFRICAR</a>
        <a class="nav-extra" href="{{ route('booking.find') }}" style="--i:5">Your booking</a>
        <a class="nav-extra" href="https://wa.me/{{ config('africar.whatsapp') }}" style="--i:6">WhatsApp</a>
        <a class="nav-extra" href="{{ config('africar.map_url') }}" style="--i:7">{{ config('africar.address') }}</a>
    </nav>
    <a class="logo" href="{{ route('home') }}">
        <img src="{{ asset('assets/brand/africar-logo'.($dark ? '-white' : '').'.webp') }}" width="480" height="{{ $dark ? 194 : 187 }}" alt="AFRICAR home">
    </a>
    <div class="header-end">
        <a class="header-phone" href="tel:{{ str_replace(' ', '', config('africar.phone')) }}"><small>{{ \App\Support\Hours::now() }}</small><span class="phone-short">Call</span> <span class="phone-long">{{ config('africar.phone') }}</span></a>
        <a class="header-book" href="{{ $dark ? '' : route('home') }}#search">Find a car</a>
    </div>
</header>
