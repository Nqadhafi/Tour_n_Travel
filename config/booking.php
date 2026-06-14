<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Booking Configuration — Putra Tour Organizer
    |--------------------------------------------------------------------------
    */

    // Down payment percentage (0–100)
    'dp_percentage' => env('DP_PERCENTAGE', 50),

    // Hours before an unpaid order is automatically cancelled
    'expiry_hours'  => env('BOOKING_EXPIRY_HOURS', 24),

    // OTP expiry in minutes
    'otp_expiry_minutes' => env('OTP_EXPIRY_MINUTES', 10),

    // Customer Sanctum token expiry in hours
    'customer_token_hours' => 24,

    // Maximum number of items in a single cart
    'max_cart_items' => 10,

    // Service addons that can be selected but are charged outside the web
    'service_addons' => [
        'airport_transfer' => 'Airport Transfer',
        'private_tour'     => 'Private Tour',
        'private_car'      => 'Private Car + Driver',
        'luxury_car'       => 'Luxury Car',
        'yacht_boat'       => 'Yacht / Boat',
        'spa_dining'       => 'Spa / Dining / Activity',
    ],

    // Note shown for service addons on checkout page
    'service_addons_note' => [
        'en' => 'Selected add-ons will be arranged and charged separately by our team based on availability and dynamic pricing.',
        'id' => 'Layanan tambahan yang dipilih akan diatur dan ditagih secara terpisah oleh tim kami sesuai ketersediaan dan harga dinamis.',
    ],
];
