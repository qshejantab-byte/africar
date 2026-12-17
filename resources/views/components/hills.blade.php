{{-- Rwanda's hills along one line from config/hills.php, drawn as a soft curve that stretches to any width.
     It is filled below the line, or above it with "sky". "from" cuts empty height off the top. --}}
@props(['line', 'sky' => false, 'from' => 0, 'n' => null])
@php
    $points = collect(config('hills')[$line])->map(fn ($metres, $i) => [$i * 5, round(100 - ($metres - 1250) / 22, 1)]);
    // Each point bends the line towards the middle of the next stretch
    $curve = 'M0 '.$points[0][1].$points->sliding(2)->map(function ($pair) {
        [[$x, $y], [$nextX, $nextY]] = $pair->values();

        return "Q$x $y ".($x + $nextX) / 2 .' '.round(($y + $nextY) / 2, 1);
    })->join('').'L995 '.$points->last()[1];
@endphp
<svg {{ $attributes }} viewBox="0 {{ $from }} 995 {{ 100 - $from }}" preserveAspectRatio="none" aria-hidden="true">
    @isset($n)<linearGradient id="mist-{{ $n }}" gradientUnits="userSpaceOnUse" x1="0" x2="0" y1="30" y2="120"><stop class="hills-top"/><stop class="hills-mist" offset="1"/></linearGradient>@endisset
    <path class="hills-fill" @isset($n)fill="url(#mist-{{ $n }})"@endisset d="{{ $curve }}V{{ $sky ? -150 : 900 }}H0Z"/>
    <path class="hills-line" d="{{ $curve }}" vector-effect="non-scaling-stroke"/>
</svg>
