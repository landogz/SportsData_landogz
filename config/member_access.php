<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Member access enforcement
    |--------------------------------------------------------------------------
    |
    | When false, logged-in users keep legacy full-board access (Auth::check
    | proxy). When true, paid subscription or admin is required for gated views.
    |
    */
    'enforce' => env('MEMBER_ACCESS_ENFORCE', false),

    'grace_until' => env('MEMBER_ACCESS_GRACE_UNTIL', '2026-10-01'),

  /*
    |--------------------------------------------------------------------------
    | Sport codes (early plan entitled_sports JSON)
    |--------------------------------------------------------------------------
    */
    'sports' => [
        'mlb' => ['label' => 'MLB', 'products' => ['mlb2026', '2mins-matrix', '2mins-complex']],
        'nfl' => ['label' => 'NFL', 'products' => ['nfltouchdown2026', '2mins-matrix', '2mins-complex']],
        'cfb' => ['label' => 'CFB', 'products' => ['cfbplayoffs2026', '2mins-matrix', '2mins-complex']],
        'cbb' => ['label' => 'CBB', 'products' => ['2mins-matrix', '2mins-complex']],
        'nba' => ['label' => 'NBA', 'products' => ['2mins-matrix', '2mins-complex']],
    ],

    /*
    |--------------------------------------------------------------------------
    | Product registry
    |--------------------------------------------------------------------------
    */
    'products' => [
        '2mins-matrix' => [
            'label' => '2 Mins Matrix',
            'url' => '/2mins-matrix',
            'sport' => null,
            'gate' => 'paid',
            'guest_preview' => true,
        ],
        '2mins-complex' => [
            'label' => '2 Mins Complex',
            'url' => '/2mins-complex',
            'sport' => null,
            'gate' => 'paid',
            'guest_preview' => true,
        ],
        'cfbplayoffs2026' => [
            'label' => 'CFB Playoffs 2026',
            'url' => '/cfbplayoffs2026',
            'sport' => 'cfb',
            'gate' => 'column',
            'free_views' => ['su'],
        ],
        'nfltouchdown2026' => [
            'label' => 'NFL Touchdown 2026',
            'url' => '/nfltouchdown2026',
            'sport' => 'nfl',
            'gate' => 'column',
            'free_views' => ['su'],
        ],
        'mlb2026' => [
            'label' => 'MLB 2026 Matrix',
            'url' => '/mlb2026',
            'sport' => 'mlb',
            'gate' => 'soft',
            'guest_preview' => true,
        ],
    ],

    /*
    | Plans that unlock all sports (entitled_sports null = all).
    */
    'all_sports_plans' => ['daily', 'weekly'],

    /*
    | Single-sport plan code from member_center.
    */
    'early_plan_code' => 'early',

];
