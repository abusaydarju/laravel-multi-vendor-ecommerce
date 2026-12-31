<?php
return [
    // Default marketplace commission (%) applied to new vendors.
    'default_commission_rate' => env('SHOP_COMMISSION_RATE', 5),
    // Cash-on-delivery delivery charges in BDT, by zone.
    'delivery_charges' => ['dhaka' => 80, 'outside_dhaka' => 120],
    'payout_minimum' => 100,
    // Tracking placeholders only. Set real IDs in .env, never in code.
    'tracking' => [
        'meta_pixel_id' => env('META_PIXEL_ID', '000000000000000'),
        'gtm_id' => env('GTM_ID', 'GTM-XXXXXXX'),
        'ga4_id' => env('GA4_ID', 'G-XXXXXXXXXX'),
    ],
];
