<x-layout title="Your booking | AFRICAR" description="Look up your AFRICAR booking." :styles="['inner', 'book']">
    <div class="book find">
        <header class="book-head"><h1>Your booking</h1><p>See whether it is confirmed, what it costs and where to come.</p></header>
        <form class="book-fields" method="post">
            @csrf
            <x-text-field name="reference" label="Booking number" hint="It starts with AFR" required autocomplete="off" autocapitalize="characters" />
            <x-text-field name="email" label="Email" type="email" hint="The one you booked with" required autocomplete="email" />
            <button class="button">Show my booking</button>
        </form>
    </div>
</x-layout>
