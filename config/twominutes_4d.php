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

    /*
    | How far back (days) the scheduled twominutes4d:grade pass looks. Results
    | land in upcoming_events within hours of a game, so a 10-day window covers
    | a full Tue-Mon sport week plus late corrections. Manual runs with --week
    | or --date are unaffected.
    */
    'grade_window_days' => (int) env('T4D_GRADE_WINDOW_DAYS', 10),

    'league_ids' => [
        'nfl' => 1,
        'cfb' => 2,
        'nba' => 3,
        'cbb' => 4,
    ],

    /*
    | Marc National TV allow-list (cross-ref ESPN scoreboard broadcasts).
    | Conference nets (ACCN, SECN, BTN, …) stay out unless Marc expands later.
    | Admin can override is_national_tv via CRUD.
    */
    'national_tv_tokens' => [
        'ESPN', 'ESPN2', 'ESPNU', 'ESPN U', 'ESPN NEWS', 'ESPNEWS', 'ESPNNEWS',
        'ABC', 'CBS', 'NBC', 'FOX',
        'FS1', 'FOX SPORTS', 'FOXSPORTS 1', 'FOX SPORTS 1', 'FOX SPORTS1',
        'USA', 'USA NETWORK', 'USA CABLE',
        'CW', 'CW NETWORK', 'THE CW',
        'TNT', 'TRUTV', 'TRU TV', 'TRU-TV', 'TBS',
        'PEACOCK', 'AMAZON', 'PRIME', 'PRIME VIDEO', 'NETFLIX',
        'NICK', 'NICKELODEON', 'NIKKELODIAN', 'NIKOLODEON',
        'NATIONAL TV', 'NATL TV', 'NATL.TV',
    ],

    'espn_cfb_scoreboard' => 'https://site.api.espn.com/apis/site/v2/sports/football/college-football/scoreboard',
];
