{{-- A responsive photo from config/photos.php. Example: <x-photo name="akagera" sizes="100vw" /> --}}
@props(['name', 'sizes' => '100vw', 'eager' => false, 'alt' => null])
@php
    $photo = config("photos.$name");
    $url = fn ($width) => asset("{$photo['file']}-$width.webp");
@endphp
<img {{ $attributes }}
    src="{{ $url(end($photo['widths'])) }}"
    srcset="{{ collect($photo['widths'])->map(fn ($w) => $url($w)." {$w}w")->join(', ') }}"
    sizes="{{ $sizes }}" width="{{ $photo['width'] }}" height="{{ $photo['height'] }}"
    alt="{{ $alt ?? $photo['alt'] }}" @if($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async">
