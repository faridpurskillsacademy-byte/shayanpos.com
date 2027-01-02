<?php
return [
    'version' => '0.7.11',
    'contact_email' => env('SHAYANPOS_CONTACT_EMAIL', 'contact@shayanpos.com'),
    'whatsapp' => env('SHAYANPOS_WHATSAPP', '8801306968286'),
    'products' => [
        'pos' => ['name' => 'ShayanPOS', 'tagline' => 'অফলাইন দোকানের জন্য POS সফটওয়্যার',
            'lifetime_price' => 25000, 'monthly_price' => 2000, 'setup_fee' => 5000, 'support_monthly' => 2000],
        'pos_website' => ['name' => 'ShayanPOS + ওয়েবসাইট', 'tagline' => 'অনলাইন দোকানের জন্য POS + ওয়েবসাইট',
            'lifetime_price' => 45000, 'monthly_price' => 3500, 'setup_fee' => 8000, 'support_monthly' => 3000],
    ],
    'extra_outlet' => ['lifetime_price' => 5000, 'monthly_price' => 500],
    'billing' => ['due_day' => 5, 'grace_days' => 7, 'offline_grace_days' => 14,
        'monthly_minimum_months' => 3, 'yearly_free_months' => 2, 'free_support_months' => 1],
    'demos' => [
        'pos' => env('SHAYANPOS_DEMO_POS_URL', 'https://demo.shayanpos.com'),
        'pos_website' => env('SHAYANPOS_DEMO_SHOP_URL', 'https://shopdemo.shayanpos.com'),
    ],
];
