<?php

return [
    'currency' => 'USD',
    'currency_symbol' => '$',

    /*
    |--------------------------------------------------------------------------
    | Subscription gateway plans (Member Center)
    |--------------------------------------------------------------------------
    */
    'plans' => [
        'early' => [
            'code' => 'early',
            'tokens' => 3, // token price (1 token = $1)
            'name' => 'Early Access Daily',
            'price' => 3.00,
            'interval' => 'day',
            'days' => 1,
            'tagline' => 'Single sport · all views',
            'features' => [
                'Early board unlock',
                'Single-sport access',
                'All Main / Matchup / SMoves views',
            ],
            'accent' => '#0369a1',
            'icon' => 'bi-sunrise',
        ],
        'daily' => [
            'code' => 'daily',
            'tokens' => 5, // token price (1 token = $1)
            'name' => 'Daily Full',
            'price' => 5.00,
            'interval' => 'day',
            'days' => 1,
            'tagline' => 'All sports · all views',
            'features' => [
                'Full multi-sport board',
                'Premium dove filters',
                'Same-day coverage',
            ],
            'accent' => '#ff6b2c',
            'icon' => 'bi-lightning-charge',
            'featured' => true,
        ],
        'weekly' => [
            'code' => 'weekly',
            'tokens' => 15, // token price (1 token = $1)
            'name' => 'Weekly Gateway',
            'price' => 15.00,
            'interval' => 'week',
            'days' => 7,
            'tagline' => 'All sports · full week',
            'features' => [
                '7-day unlimited board access',
                'All sports & views',
                'Best value for the slate',
            ],
            'accent' => '#059669',
            'icon' => 'bi-calendar-week',
        ],
    ],

    'token_packs' => [
        [
            'code' => 'tok_25',
            'name' => 'Starter Pack',
            'tokens' => 25,
            'bonus' => 0,
            'price' => 25.00,
        ],
        [
            'code' => 'tok_60',
            'name' => 'Value Pack',
            'tokens' => 50,
            'bonus' => 10,
            'price' => 50.00,
            'featured' => true,
        ],
        [
            'code' => 'tok_140',
            'name' => 'Pro Pack',
            'tokens' => 120,
            'bonus' => 20,
            'price' => 120.00,
        ],
    ],

    'promos' => [
        'EARLY3' => [
            'code' => 'EARLY3',
            'label' => 'Early Access day pass',
            'plan' => 'early',
            'days' => 1,
        ],
        'WEEK15' => [
            'code' => 'WEEK15',
            'label' => 'Weekly gateway trial',
            'plan' => 'weekly',
            'days' => 7,
        ],
        'WELCOME' => [
            'code' => 'WELCOME',
            'label' => 'Welcome bonus tokens',
            'tokens_bonus' => 10,
        ],
    ],
];
