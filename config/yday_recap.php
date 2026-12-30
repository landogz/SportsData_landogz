<?php

return [
    // Games shown before "Show all".
    'preview_count' => 3,

    'cache_seconds' => 300,

    // The boards keep no date, so a sport drops off once its newest graded row is older than this.
    'max_age_days' => [
        'nba' => 3,
        'cbb' => 3,
        'nfl' => 10,
        'cfb' => 10,
    ],

    // Plans from config/member_center.php sold beside the recap.
    'plans' => ['early', 'daily'],

    'products' => [
        '2mins' => [
            'label' => '2 Mins',
            'sports' => ['nba', 'cbb', 'nfl', 'cfb'],
        ],
        '4core' => [
            'label' => '4 Core',
            'sports' => ['nba', 'nfl', 'cfb'],
        ],
    ],

    // Each 4 Core board reads these columns its own way; this mirrors the public yday blades.
    'four_core' => [
        'nba' => ['table' => 'nba4s', 'team_key' => 'id', 'foe' => 'foe', 'play_on' => 'foe_play', 'url' => '/nba4corey'],
        'nfl' => ['table' => 'nfl4s', 'team_key' => 'id', 'foe' => 'foe_play', 'play_on' => 'foe', 'url' => '/nfl4corey'],
        'cfb' => ['table' => 'cfb4s', 'team_key' => 'team_id', 'foe' => 'foe', 'play_on' => null, 'url' => '/cfb4corey'],
    ],
];
