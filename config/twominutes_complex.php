<?php

return [
    'title' => '2 Mins Reports',
    'subtitle' => 'Inside Scores · SportsData Odds',
    'sports' => [
        'mlb' => [
            'key' => 'mlb',
            'label' => 'MLB',
            'icon' => '⚾',
            'icon_bg' => '#0f2a0f',
            'empty' => 'Coming Soon',
        ],
        'nba' => [
            'key' => 'nba',
            'label' => 'NBA',
            'icon' => '🏀',
            'icon_bg' => '#0f0f2a',
            'empty' => null,
        ],
        'nfl' => [
            'key' => 'nfl',
            'label' => 'NFL',
            'icon' => '🏈',
            'icon_bg' => '#0f1e0f',
            'empty' => null,
        ],
        'cbb' => [
            'key' => 'cbb',
            'label' => 'CBB',
            'icon' => '🏀',
            'icon_bg' => '#0f0f1e',
            'empty' => 'Off-Season',
        ],
        'cfb' => [
            'key' => 'cfb',
            'label' => 'CFB',
            'icon' => '🏈',
            'icon_bg' => '#1e0f0f',
            'empty' => null,
        ],
        'all' => [
            'key' => 'all',
            'label' => 'All Time',
            'icon' => '📊',
            'icon_bg' => '#1a1a1a',
            'empty' => 'Full Records',
        ],
    ],
    // Customer-facing grade thresholds on PCT (display layer only).
    'grades' => [
        'A' => ['min' => 54, 'label' => 'Elite', 'tone' => 'elite'],
        'B' => ['min' => 52, 'label' => 'Strong', 'tone' => 'strong'],
        'C' => ['min' => 50, 'label' => 'Lean', 'tone' => 'lean'],
        'D' => ['min' => 0, 'label' => 'Watch', 'tone' => 'watch'],
    ],
    'premium_limit' => 24,
    'free_premium_limit' => 6,
    'free_file_per_page' => 12,
    'member_file_per_page' => 200,
    'default_sport' => 'cfb',
    'preferred_tc' => ['Overall', 'Site', 'Series', 'Situational'],
    'classic_routes' => [
        ['key' => 'nba', 'label' => 'NBA', 'url' => '/nba2mins'],
        ['key' => 'cfb', 'label' => 'CFB', 'url' => '/cfb2mins'],
        ['key' => 'nfl', 'label' => 'NFL', 'url' => '/nfl2mins'],
        ['key' => 'cbb', 'label' => 'CBB', 'url' => '/cbb2mins'],
        ['key' => 'mlb', 'label' => 'MLB', 'url' => '/mlb2mins'],
    ],

    /*
    | Soft DevTools / copy shield on /2mins-complex (copy-guard.js).
    | TWOMINUTES_COMPLEX_DEVTOOLS_BLOCK=true|false
    */
    'devtools_block' => filter_var(
        env('TWOMINUTES_COMPLEX_DEVTOOLS_BLOCK', true),
        FILTER_VALIDATE_BOOLEAN
    ),
];
