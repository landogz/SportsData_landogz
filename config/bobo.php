<?php

return [
    'brand' => "bobos",
    'api_base' => 'https://api.bettingpros.com/v3/props',
    // Public key embedded in BettingPros web client (required by API Gateway).
    'api_key' => env('BETTINGPROS_API_KEY', 'CHi8Hy5CEE4khd46XNYL23dCFX96oUdw6qOt1Dnh'),
    'page_limit' => 100,
    'request' => [
        'sort' => 'diff',
        'sort_direction' => 'desc',
        'performance_type_sort' => 'last_15',
        'performance_type_filter' => 'last_15',
        'include_selections' => 'false',
        'include_markets' => 'true',
        'include_events' => 'true',
        'min_odds' => -1000,
        'max_odds' => 1000,
        'ev_threshold_min' => -0.4,
        'ev_threshold_max' => 0.4,
        // event_status is set per request: upcoming for today/future, omitted for past dates
    ],
    // Optional official WNBA.com box-score URLs/IDs for yesterday grading backup.
    // Example: 'https://www.wnba.com/game/was-vs-gsv-1022600190/box-score' or '1022600190'
    'wnba_boxscore_urls' => [],
    'sports' => [
        'NBA' => [
            'label' => 'NBA',
            'markets' => [
                'pts' => [
                    'id' => '156',
                    'label' => 'Pts',
                    'prop_suffix' => 'Pts',
                ],
                'pra' => [
                    'id' => '338',
                    'label' => 'Pts + Ast + Reb',
                    'prop_suffix' => 'Pts + Ast + Reb',
                    // BettingPros combo format used on site
                    'id_combo' => '156:338',
                ],
            ],
        ],
        'WNBA' => [
            'label' => 'WNBA',
            'markets' => [
                'pts' => [
                    'id' => '393',
                    'label' => 'Pts',
                    'prop_suffix' => 'Pts',
                ],
                'pra' => [
                    'id' => '396',
                    'label' => 'Pts + Ast + Reb',
                    'prop_suffix' => 'Pts + Ast + Reb',
                    'id_combo' => '393:396',
                ],
            ],
        ],
        'NFL' => [
            'label' => 'NFL',
            'markets' => [
                'pass_yds' => [
                    'id' => '103',
                    'label' => 'Pass Yds',
                    'prop_suffix' => 'Pass Yds',
                ],
                'rush_yds' => [
                    'id' => '107',
                    'label' => 'Rush Yds',
                    'prop_suffix' => 'Rush Yds',
                ],
                'rec_yds' => [
                    'id' => '105',
                    'label' => 'Rec Yds',
                    'prop_suffix' => 'Rec Yds',
                ],
                'receptions' => [
                    'id' => '104',
                    'label' => 'Receptions',
                    'prop_suffix' => 'Receptions',
                ],
                'anytime_td' => [
                    'id' => '78',
                    'label' => 'Anytime TD',
                    'prop_suffix' => 'Anytime TD',
                ],
            ],
        ],
    ],
];
