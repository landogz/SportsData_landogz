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
    'preferred_tc' => ['Overall', 'Site', 'Series', 'Situational'],
];
