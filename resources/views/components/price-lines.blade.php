{{-- The price, line by line. book.js adds extras to it while the visitor chooses. --}}
@props(['lines', 'total' => null, 'label' => 'Estimated total', 'days'])
@use('App\Support\Quote')
<dl {{ $attributes->class('price-lines') }}>
    @foreach ($lines as $line)
        @if ($line['per'] === 'percent')
            <div data-vat="{{ $line['price'] }}"><dt>VAT, {{ $line['price'] }}%</dt><dd>{{ Quote::money($line['amount']) }}</dd></div>
        @else
            <div><dt>{{ $line['name'] }}<small>{{ Quote::money($line['price']) }}{{ $line['per'] === 'day' ? " x $days ".Str::plural('day', $days) : ', once' }}</small></dt><dd>{{ Quote::money($line['amount']) }}</dd></div>
        @endif
    @endforeach
    <div class="price-total"><dt>{{ $label }}</dt><dd>{{ $total === null ? 'On request' : Quote::money($total) }}</dd></div>
</dl>
