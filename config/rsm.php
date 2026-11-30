<?php

return [
    'timezone' => 'Africa/Johannesburg',

    // Used once, when the database is first seeded.
    'admin_email' => env('RSM_ADMIN_EMAIL'),
    'admin_password' => env('RSM_ADMIN_PASSWORD'),

    'categories' => ['Arts & Crafts', 'Food & Drink', 'Fashion', 'Vintage & Antiques', 'Jewellery', 'Home & Decor', 'Books & Music', 'Pre-loved', 'Services'],

    'booking_types' => [
        'stall' => ['label' => 'General stall', 'setting' => 'fee_stall'],
        'table' => ['label' => 'Single table', 'setting' => 'fee_table'],
        'boot_sale' => ['label' => 'Car boot sale bay', 'setting' => 'fee_boot_sale'],
    ],

    'ad_placements' => [
        'home_top' => 'Home: below the slideshow',
        'home_middle' => 'Home: middle of page',
        'directory' => 'Traders, shop and search pages',
        'sidebar' => 'News, events and article sidebar',
        'footer' => 'Above the footer on all pages',
    ],

    // Editable under Admin > Settings. These are the starting values.
    'settings' => [
        'phone' => '072 243 8582',
        'phone_traders' => '083 746 0166',
        'email' => 'info@rosebanksundaymarket.co.za',
        'address' => 'Rooftop, Rosebank Mall, 50 Bath Ave, Rosebank, Johannesburg',
        'map_query' => 'Rosebank Sunday Market, 50 Bath Ave, Rosebank, Johannesburg',
        'hours' => 'Every Sunday, 09:00 to 16:00',
        'facebook' => 'https://www.facebook.com/RosebankSundayMarket/',
        'instagram' => '',
        'tiktok' => '',
        'x' => '',
        'youtube' => '',
        'whatsapp' => '',
        'fee_stall' => '495',
        'fee_table' => '360',
        'fee_extra_table' => '50',
        'fee_boot_sale' => '300',
        'bank_details' => 'Banking details will be confirmed by the market office.',
        'hero_fallback_url' => 'https://images.unsplash.com/photo-1488459716781-31db52582fe9?auto=format&fit=crop&w=1600&q=75',
    ],
];
