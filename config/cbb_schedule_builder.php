<?php

$allConferences = [
    'A10', 'AAC', 'ACC', 'ASC', 'B10', 'B12', 'BES', 'BWS', 'CAA',
    'HOR', 'IVY', 'MA', 'MAC', 'MVC', 'MWC', 'P10', 'SBT', 'SEC', 'USA', 'WCC',
];

return [
    'teams_path' => storage_path('app/cbb-schedule-builder/CB_Teams.txt'),

    /*
    | Marc: default ALL conferences — catch what’s available (no hand-picking 17).
    */
    'default_conferences' => $allConferences,

    'all_conferences' => $allConferences,

    'season_start' => '2026-11-01',

    /*
    | Max days (inclusive) per request when "Include ESPN lines" is on: lines cost one ESPN call per game.
    */
    'max_range_days_with_odds' => 3,

    'export_header' => [
        'Team', 'Foe', 'Date', 'Site', 'Line', 'OULine', 'TScore', 'FScore',
        'TConf', 'FConf', 'RVNG', 'Key',
    ],

    'espn' => [
        'scoreboard' => 'https://site.api.espn.com/apis/site/v2/sports/basketball/mens-college-basketball/scoreboard',
        'summary' => 'https://site.api.espn.com/apis/site/v2/sports/basketball/mens-college-basketball/summary',
        'user_agent' => 'sportsdata-odds-cbb-schedule-builder/1.0',
        'timeout' => 45,
        'odds_pause_ms' => 80,
        // Cache for scoreboard + per-game lines so Download reuses what Preview fetched.
        'ttl_past' => 21600,
        'ttl_live' => 300,
    ],
];
