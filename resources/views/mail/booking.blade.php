@use('App\Support\Quote')
<!doctype html>
<html lang="en">
<body style="margin:0;padding:32px 20px;background:#f4f6f5;color:#000000;font:16px/1.55 Montserrat,Arial,sans-serif">
<div style="max-width:560px;margin:auto;background:#fff;padding:36px 32px">
    <p style="margin:0;color:#01844e"><strong>AFRICAR</strong></p>
    <h1 style="margin:20px 0 8px;font-size:28px;line-height:1.2;font-weight:400">{{ $forStaff ? ucfirst($booking->status).' by '.$booking->name : \App\Mail\BookingMail::SUBJECTS[$booking->status] }}</h1>
    @unless ($forStaff)
        <p>{{ ['requested' => 'AFRICAR checks the car for your dates and answers with the total and the deposit. You pay nothing now.', 'confirmed' => 'Come to the office at pickup time and collect the keys.', 'declined' => 'AFRICAR cannot offer this car for your dates. Other cars may be free.', 'cancelled' => 'This booking does not go ahead.'][$booking->status] }}</p>
    @endunless
    @if ($booking->answer && ! $forStaff)<p style="border-left:3px solid #01844e;padding-left:14px">{{ $booking->answer }}</p>@endif
    <table style="width:100%;border-collapse:collapse;margin:24px 0">
        @foreach (array_filter([
            'Number' => $booking->reference,
            'Car' => $booking->vehicle->name,
            'Pick up' => $booking->pickup_at->format('D j M Y, H:i'),
            'Return' => $booking->return_at->format('D j M Y, H:i'),
            'People' => $booking->people.', '.($booking->with_driver ? 'with a driver' : 'self-drive'),
            'Extras' => collect($booking->price_lines)->pluck('name')->reject(fn ($name) => in_array($name, [$booking->vehicle->name, 'VAT']))->join('; '),
            $booking->total_usd ? 'Total with VAT' : 'Estimate with VAT' => $booking->priceLabel(),
            'Deposit' => $booking->deposit_usd === null ? null : Quote::money($booking->deposit_usd),
            'Name' => $forStaff ? $booking->name : null,
            'Phone' => $forStaff ? $booking->phone : null,
            'Email' => $forStaff ? $booking->email : null,
            'Note' => $forStaff ? $booking->note : null,
        ]) as $name => $value)
            <tr><td style="padding:8px 16px 8px 0;border-top:1px solid #e2e9e5;color:#4d5752;vertical-align:top">{{ $name }}</td><td style="padding:8px 0;border-top:1px solid #e2e9e5">{{ $value }}</td></tr>
        @endforeach
    </table>
    <p><a href="{{ $forStaff ? route('staff') : route('booking', $booking) }}" style="display:inline-block;background:#01844e;color:#ffffff;padding:16px 26px;text-decoration:none"><strong>{{ $forStaff ? 'Open the booking desk' : 'Open your booking' }}</strong></a></p>
    <p style="color:#4d5752;font-size:14px">{{ config('africar.address') }}<br>{{ config('africar.phone') }}</p>
</div>
</body>
</html>
