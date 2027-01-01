<?php

return [
    'default_sport' => 'cbb',

    'sports' => [
        'nba' => [
            'label' => 'NBA',
            'teams_path' => resource_path('nba-schedule-builder/NBA_Teams.txt'),
            'season_start' => '2026-10-21',
            'include_z' => false,
            'export_format' => 'nba_logs',
            'export_header' => [
                'Team', 'Foe', 'Date', 'Site', 'Line', 'OULine', 'TScore', 'FScore',
                'SU', 'ATS', 'OUATS', 'RVNG',
            ],
            'espn' => [
                'scoreboard' => 'https://site.api.espn.com/apis/site/v2/sports/basketball/nba/scoreboard',
                'summary' => 'https://site.api.espn.com/apis/site/v2/sports/basketball/nba/summary',
                'groups' => null,
                'limit' => 50,
            ],
        ],
        'cfb' => [
            'label' => 'CFB',
            'teams_path' => resource_path('cfb-schedule-builder/CFB_Teams.txt'),
            'season_start' => '2026-08-29',
            'include_z' => true,
            'export_format' => 'cfb_schedule',
            // Sample CFB_2026Schedule.txt repeats Site.
            'export_header' => [
                'Team', 'Foe', 'Site', 'Site', 'SU', 'TScore', 'FScore', 'Line', 'OULine', 'Site',
            ],
            'espn' => [
                'scoreboard' => 'https://site.api.espn.com/apis/site/v2/sports/football/college-football/scoreboard',
                'summary' => 'https://site.api.espn.com/apis/site/v2/sports/football/college-football/summary',
                'groups' => 80,
                'limit' => 300,
            ],
        ],
        'nfl' => [
            'label' => 'NFL',
            'teams_path' => resource_path('nfl-schedule-builder/NFL_Teams.txt'),
            'season_start' => '2026-09-09',
            'include_z' => false,
            'export_format' => 'nfl_schedule',
            'export_header' => [
                'Team', 'Foe', 'Site', 'RVNG', 'Date', 'SU', 'TScore', 'FScore', 'Line', 'OULine',
            ],
            'espn' => [
                'scoreboard' => 'https://site.api.espn.com/apis/site/v2/sports/football/nfl/scoreboard',
                'summary' => 'https://site.api.espn.com/apis/site/v2/sports/football/nfl/summary',
                'groups' => null,
                'limit' => 50,
            ],
        ],
    ],

    'espn' => [
        'user_agent' => 'sportsdata-odds-schedule-builder/1.0',
        'timeout' => 45,
        'odds_pause_ms' => 80,
        'ttl_past' => 21600,
        'ttl_live' => 300,
    ],

    'max_range_days_with_odds' => 3,
];
