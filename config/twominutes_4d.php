<?php

return [
    /*
    | Tuesday (ET) that opens Week 0 for each sport season.
    | Week window is always Tuesday 00:00 ET → following Monday 23:59 ET.
    */
    'season_week0_tuesday' => [
        'cfb' => env('T4D_CFB_WEEK0_TUESDAY', '2026-08-25'),
        'nfl' => env('T4D_NFL_WEEK0_TUESDAY', '2026-09-08'),
    ],

    'league_ids' => [
        'nfl' => 1,
        'cfb' => 2,
        'nba' => 3,
        'cbb' => 4,
    ],

    /*
    | Soft heuristics when import has no TV / Top 24 columns.
    | Admin can override is_national_tv / is_top24 via CRUD.
    */
    'national_tv_tokens' => [
        'ESPN', 'ESPN2', 'ESPNU', 'ESPN NEWS', 'ESPNEWS',
        'ABC', 'CBS', 'NBC', 'FOX', 'FS1', 'FOX SPORTS', 'FOXSPORTS 1', 'FOX SPORTS 1',
        'USA', 'USA NETWORK', 'CW', 'CW NETWORK',
        'TNT', 'TRUTV', 'TRU TV', 'TBS',
        'PEACOCK', 'AMAZON', 'PRIME', 'NETFLIX',
        'NATIONAL TV', 'NATL TV', 'NATL.TV',
    ],
];
