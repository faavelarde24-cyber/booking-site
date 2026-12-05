<?php
// Everything a client changes lives here. One copy of this file per client.
return [
    'business' => [
        'name'      => 'Kanto Cuts Barbershop',
        'tagline'   => 'Walk in fresh, walk out sharper.',
        'address'   => 'Quezon Ave, Lucena City, Quezon',
        'phone'     => '0912 345 6789',
        'messenger' => 'https://m.me/yourpage',
        'color'     => '#1f6f5c', // brand color used for buttons and accents
    ],

    // key => name + price in pesos. The key is what gets stored in the DB.
    'services' => [
        'haircut' => ['name' => 'Haircut',            'price' => 150],
        'shave'   => ['name' => 'Hot towel shave',    'price' => 120],
        'combo'   => ['name' => 'Haircut + shave',    'price' => 250],
        'kids'    => ['name' => 'Kids haircut (≤12)', 'price' => 100],
    ],

    // ISO weekday (1 = Monday ... 7 = Sunday) => [open, close]. Leave a day out to close it.
    'hours' => [
        1 => ['09:00', '18:00'],
        2 => ['09:00', '18:00'],
        3 => ['09:00', '18:00'],
        4 => ['09:00', '18:00'],
        5 => ['09:00', '19:00'],
        6 => ['08:00', '19:00'],
    ],
    'slot_minutes' => 60,
    'days_ahead'   => 30,
    'timezone'     => 'Asia/Manila',

    'db' => [
        'dsn'  => 'mysql:host=localhost;dbname=booking;charset=utf8mb4',
        'user' => 'booking',
        'pass' => 'booking',
    ],

    // Default password is "changeme". Make a new hash per client:
    // php -r "echo password_hash('their-password', PASSWORD_DEFAULT);"
    'admin_password_hash' => '$2y$10$i2KF79VDu71QShVIIzT2leey/sQzqgQWk69US.m0hKTsQ.fBgvQ/S',
];
