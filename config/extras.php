<?php

/*
| Extras and prices in US dollars, as offered in the booking form on africar.rw on 7 December 2026.
| AFRICAR must still confirm them. "per" is day or rental. "for" limits an extra to self-drive or to trips with a driver.
*/
return [
    'driver' => ['name' => 'Your driver', 'per' => 'day', 'for' => 'driver', 'required' => true, 'options' => [
        'kigali' => ['Within Kigali', 15],
        'outside' => ['Outside Kigali', 25],
    ]],
    'transfer' => ['name' => 'Airport transfer', 'per' => 'rental', 'options' => [
        'kigali' => ['In Kigali', 50],
        'outside' => ['Outside Kigali', 150],
    ]],
    'dropoff' => ['name' => 'Airport drop-off', 'per' => 'rental', 'options' => [
        'kigali' => ['In Kigali', 50],
        'outside' => ['Outside Kigali', 150],
    ]],
    'second' => ['name' => 'Additional driver', 'per' => 'day', 'for' => 'self', 'options' => [
        'yes' => ['Add', 15],
    ]],
    'guide' => ['name' => 'Professional guide', 'per' => 'day', 'options' => [
        'yes' => ['Add', 50],
    ]],
];
