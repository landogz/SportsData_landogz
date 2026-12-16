<?php

/*
| Inmate Exchange "Use ESPN data" toggle.
| When ON the slate is built from ESPN only (the odds feed is not queried).
| Keyed by odds `league_id` (config/staticdata.php). Leagues not listed (Soccer, Golf, CFL, …)
| produce no ESPN block.
|
| rot_start: ESPN has no rotation numbers, so games are numbered in start-time order from here
|            (away = n, home = n + 1), using the usual book ranges.
| abbr:      same league_abbreviation the odds feed uses, so line 1 of each block is unchanged.
*/
return [
    'user_agent' => 'sportsdata-odds-inmate-exchange/1.0',

    // Master switch for ESPN data in Inmate Exchange (admin page, API, exports, and the
    // manual use_espn flag). OFF by default: ESPN data is not approved for customers yet.
    'fallback_enabled' => (bool) env('INMATE_EXCHANGE_ESPN_FALLBACK', false),

    // Short on purpose: a slow ESPN must never hold up customer messages. After the first
    // timeout / connection error / 5xx the client stops calling ESPN for 60 s (per process).
    'timeout' => 5,
    'connect_timeout' => 3,
    'down_seconds' => 60,
    'base' => 'https://site.api.espn.com/apis/site/v2/sports',
    'core_base' => 'https://sports.core.api.espn.com/v2/sports',

    // Cache seconds: finished days change rarely, today's slate moves.
    'ttl_past' => 3600,
    'ttl_live' => 60,

    'leagues' => [
        1 => ['path' => 'football/nfl', 'groups' => [null], 'periods' => 'quarter', 'abbr' => 'NFL', 'rot_start' => 101],
        2 => ['path' => 'football/college-football', 'groups' => [80, 81], 'periods' => 'quarter', 'abbr' => 'CFB', 'rot_start' => 301],
        3 => ['path' => 'basketball/nba', 'groups' => [null], 'periods' => 'quarter', 'first_period_id' => 158, 'abbr' => 'NBA', 'rot_start' => 501],
        4 => ['path' => 'basketball/mens-college-basketball', 'groups' => [50], 'periods' => 'half', 'first_period_id' => 176, 'abbr' => 'CBK', 'rot_start' => 601],
        5 => ['path' => 'baseball/mlb', 'groups' => [null], 'periods' => 'inning', 'abbr' => 'MLB', 'rot_start' => 901],
        7 => ['path' => 'hockey/nhl', 'groups' => [null], 'periods' => 'period', 'first_period_id' => 230, 'abbr' => 'NHL', 'rot_start' => 51],
        8 => ['path' => 'basketball/wnba', 'groups' => [null], 'periods' => 'quarter', 'first_period_id' => 167, 'abbr' => 'WNBA', 'rot_start' => 701],
    ],
];
