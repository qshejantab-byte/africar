{{-- The frame around every staff page. --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | AFRICAR desk</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @foreach (['base', 'book', 'staff'] as $file)
        <link rel="stylesheet" href="{{ asset("css/$file.css") }}?v={{ filemtime(public_path("css/$file.css")) }}">
    @endforeach
</head>
<body class="desk">
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="desk-top">
        <a class="desk-logo" href="{{ route('staff') }}"><img src="{{ asset('assets/brand/africar-logo-white.webp') }}" width="480" height="194" alt="AFRICAR desk"></a>
        @auth
            <nav aria-label="Desk">
                @foreach (['staff' => 'Bookings', 'staff.calendar' => 'Cars out', 'staff.fleet' => 'Cars and prices'] as $route => $name)
                    <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $name }}</a>
                @endforeach
            </nav>
            <form action="{{ route('staff.logout') }}" method="post">@csrf<span>{{ auth()->user()->name }}</span> <button class="lane">Sign out</button></form>
        @endauth
    </header>
    <main id="main">
        @if (session('done'))<p class="desk-done" role="status">{{ session('done') }}</p>@endif
        @yield('page')
    </main>
</body>
</html>
