@props(['title', 'description', 'styles' => [], 'header' => 'light', 'image' => 'kivu-belt', 'bare' => false, 'private' => false])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset(config("photos.$image.file").'-1200.webp') }}">
    <meta name="theme-color" content="#000000">
    @if ($private || ! app()->isProduction())<meta name="robots" content="noindex, nofollow">@endif
    @if ($private)<meta name="referrer" content="no-referrer">@endif
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('assets/fonts/montserrat-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    @foreach (['base', ...$styles] as $file)
        <link rel="stylesheet" href="{{ asset("css/$file.css") }}?v={{ filemtime(public_path("css/$file.css")) }}">
    @endforeach
    <script>document.documentElement.classList.add("js"); if (!matchMedia("(prefers-reduced-motion: reduce)").matches && !navigator.connection?.saveData) document.documentElement.classList.add("motion");</script>
    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
    {{ $head ?? '' }}
</head>
<body>
    @unless ($bare)
    <a class="skip-link" href="#main">Skip to content</a>

    <x-header :dark="$header === 'dark'" />

    @endunless
    <main id="main">{{ $slot }}</main>
    @unless ($bare)

    <x-footer />
    @endunless
</body>
</html>
