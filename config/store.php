<?php

return [
    'currency' => env('STORE_CURRENCY', 'PKR'),

    'currency_symbol' => env('STORE_CURRENCY_SYMBOL', 'Rs. '),

    'tax_rate' => (float) env('STORE_TAX_RATE', 0.05),

    'shipping_flat_cents' => (int) env('STORE_SHIPPING_FLAT_CENTS', 35000),

    'free_shipping_threshold_cents' => (int) env('STORE_FREE_SHIPPING_THRESHOLD_CENTS', 1500000),

    'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET', 'titan_iron_sandbox_webhook_secret'),

    'wallets' => [
        'jazzcash' => [
            'label' => 'JazzCash',
            'account_title' => env('JAZZCASH_ACCOUNT_TITLE', 'TITAN IRON ATHLETICS'),
            'account_number' => env('JAZZCASH_ACCOUNT_NUMBER', '0300-1234567'),
            'instructions' => 'Send the exact order total via JazzCash App or *786# and enter your 11/12-digit Transaction ID (TID).',
        ],
        'easypaisa' => [
            'label' => 'Easypaisa',
            'account_title' => env('EASYPAISA_ACCOUNT_TITLE', 'TITAN IRON ATHLETICS'),
            'account_number' => env('EASYPAISA_ACCOUNT_NUMBER', '0345-1234567'),
            'instructions' => 'Transfer via Easypaisa App and enter your Transaction ID (TID) below.',
        ],
        'nayapay' => [
            'label' => 'NayaPay / Raast',
            'account_title' => env('NAYAPAY_ACCOUNT_TITLE', 'TITAN IRON ATHLETICS'),
            'account_number' => env('NAYAPAY_ACCOUNT_NUMBER', '0312-1234567 | IBAN: PK36NAYA0000003121234567'),
            'instructions' => 'Send via NayaPay ID or free Raast transfer and enter your Transaction Reference ID.',
        ],
    ],

    'whatsapp_number' => env('WHATSAPP_NUMBER', '923001234567'),

    'whatsapp_greeting' => env('WHATSAPP_GREETING', 'Assalam o Alaikum Titan Iron! I need assistance with gear or coaching.'),

    'coaching_packages' => [
        'blueprint_4w' => [
            'name' => '4-Week Training & Macro Blueprint',
            'price_cents' => 1250000,
            'duration' => '4 Weeks',
            'badge' => 'STARTER',
            'featured' => false,
            'features' => [
                'Custom 4 or 5-day training split',
                'Personalized TDEE macro & meal plan',
                'Supplement & hydration protocol',
                '1 mid-block adjustment check-in',
            ],
        ],
        'hypertrophy_12w' => [
            'name' => '12-Week Hypertrophy & Transformation',
            'price_cents' => 2850000,
            'duration' => '12 Weeks',
            'badge' => 'MOST POPULAR',
            'featured' => true,
            'features' => [
                'Periodized 12-week hypertrophy mesocycle',
                'Bi-weekly physique & biofeedback check-ins',
                'Carb-cycling & recovery adjustments',
                'Form video breakdown via WhatsApp',
            ],
        ],
        'contest_prep_16w' => [
            'name' => '16-Week Pro Stage & Contest Prep',
            'price_cents' => 4800000,
            'duration' => '16 Weeks',
            'badge' => 'PRO PREP',
            'featured' => false,
            'features' => [
                'Weekly physique check-ins & posing critique',
                'Peak-week water, sodium & carb protocol',
                'Direct priority WhatsApp access with Marcus',
                'Post-show reverse diet blueprint',
            ],
        ],
    ],
];
