{{-- The way into a car's showroom. A car without any picture has no showroom yet, and says so. --}}
@props(['vehicle', 'query' => []])
@php
    $media = \App\Support\Showroom::media($vehicle);
    $ready = \App\Support\Showroom::ready($vehicle);
    $photos = count($media['photos'] ?? []);
    $text = $ready === ['Photos'] ? $photos.' '.Str::plural('photo', $photos).' so far, 360° views to come' : implode(', ', $ready);
@endphp
<span class="room-link">
    @if ($ready)
        <a class="button button-room" href="{{ route('vehicle.showroom', ['vehicle' => $vehicle] + $query) }}">Open the showroom<span class="visually-hidden">, {{ $vehicle->name }}</span></a>
        <small>{{ $text }}</small>
    @else
        <small>Showroom opens when this car is photographed</small>
    @endif
</span>
