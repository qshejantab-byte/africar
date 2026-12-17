<?php

// Contact details from africar.rw and the company profile. Where they differ, africar.rw wins.
return [
    'phone' => '+250 788 352 003',
    'whatsapp' => '250788352003',
    'email' => 'info@africar.rw',
    'street' => 'KG 9 Avenue, n°7',
    'address' => 'KG 9 Avenue, n°7, Kigali',
    // The accounts africar.rw links to
    'social' => [
        'Instagram' => 'https://www.instagram.com/africar_rw/',
        'Facebook' => 'https://www.facebook.com/profile.php?id=61593370505614',
        'TikTok' => 'https://www.tiktok.com/@africar_rw',
    ],
    'opens' => '08:00', // every day
    'closes' => '19:00',
    'map_url' => 'https://maps.app.goo.gl/oWTVQxuBecZP2Riv9',

    // From the company profile. "ask" is the start of the WhatsApp message.
    'services' => [
        'rent' => ['name' => 'Daily, weekly and monthly hire', 'text' => 'City cars, SUVs and safari 4x4s, with or without a driver.', 'ask' => null],
        'lease' => ['name' => 'Corporate leasing', 'text' => 'A monthly fleet for your company or organisation.', 'ask' => 'I would like to ask about leasing cars for my organisation.'],
        'transfer' => ['name' => 'Transfers and pickups', 'text' => 'From the airport, your hotel or any address you choose.', 'ask' => 'I would like to ask about a transfer.'],
        'tour' => ['name' => 'Guided tours', 'text' => 'See Rwanda with an experienced guide.', 'ask' => 'I would like to ask about a guided tour.'],
    ],
    'clients' => ['Wilderness', 'TotalEnergies', 'Rubis', 'Rwandamotor', 'Q-Sourcing Servtec', 'Ikaze', 'Go-Further', 'Oath Africa'],

    // AFRICAR's rates do not include VAT. The estimate adds it, so the total a customer sees is what they pay.
    'vat_percent' => 18,

    // Booking on this website. It stays off until AFRICAR decides to switch over from the existing site:
    // two systems that take bookings at the same time would give the same car away twice.
    'bookings_open' => (bool) env('BOOKINGS_OPEN', false),

    // Until then the existing site is the only place that takes real bookings.
    'live_booking_url' => 'https://africar.rw/booking/',
    'terms_url' => 'https://africar.rw/terms-and-conditions/',
    'privacy_url' => 'https://africar.rw/privacy-policy/',
];
