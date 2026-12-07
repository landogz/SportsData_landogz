<?php

return [
    'currency' => 'USD',

    'memberships' => [
        'member' => [
            'code' => 'member',
            'label' => 'Member',
            'price' => 14.00,
            'days' => 365,
        ],
        'vip' => [
            'code' => 'vip',
            'label' => 'VIP',
            'price' => 25.00,
            'days' => 365,
        ],
    ],

    'packages' => [
        'basic' => [
            'code' => 'basic',
            'label' => 'Basic Package',
            'price' => 9.00,
            'member_price' => 7.00,
            'vip_price' => 5.00,
            'days' => 30,
        ],
        'stats' => [
            'code' => 'stats',
            'label' => 'Stats Package',
            'price' => 19.00,
            'days' => 30,
        ],
        'exotics' => [
            'code' => 'exotics',
            'label' => 'Exotics Package',
            'price' => 29.00,
            'days' => 30,
        ],
    ],

    // Renewal notice: sub_exp_date between runDate - past and runDate + ahead (ET).
    'renewal' => [
        'window_past_days' => 14,
        'window_ahead_days' => 37,
        'default_package' => 'basic',
    ],
];
