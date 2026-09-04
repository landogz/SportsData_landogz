<?php

/*
|--------------------------------------------------------------------------
| 2 Mins Admin registry
|--------------------------------------------------------------------------
|
| The legacy 2 Mins boards are four near-identical tables driven by four
| copy-pasted controllers. This registry is the single description of that
| shape so the new admin serves every sport from one service, one repository
| and one page.
|
| Values here were read off the live schema and the legacy admin dropdowns,
| not assumed. Two traps worth knowing:
|
|  - Sections are just the `category` string, and they are NOT the same per
|    sport: CFB and CBB carry "The TV Good" / "The TV Bad" that NFL and NBA
|    do not have.
|  - There is no date column. A board day is the `game` column, which only
|    ever holds "today" or "yesterday".
|
*/

return [

    /*
    | Master switch for the retired legacy admin forms (/cbbsettings,
    | /sousettings, /nba2mins-admin).
    | /cfbsettings, /cfbsousettings, /nflsettings, and /nflsousettings stay
    | always registered as Old / Reference.
    | Off means the gated URLs above are never registered (404). Flip it on only
    | when a manual fallback for NBA/CBB is genuinely needed.
    */
    'legacy_forms_enabled' => (bool) env('TWOMINS_LEGACY_FORMS', false),

    /*
    | The two boards that share each table. `sections` are the exact
    | `category` values written to the DB; the key order is the display order.
    */
    'boards' => [
        'ats' => 'ATS',
        'ou' => 'OU',
    ],

    'days' => [
        'today' => 'Today',
        'yesterday' => "Y'day",
    ],

    /*
    | The right-hand result marker. Ghost only swaps the team logo for a ghost
    | image on the public board, it does not remove the row -- that is what the
    | separate `hidden` flag is for.
    */
    'statuses' => [
        '' => 'None',
        'Win' => 'Win',
        'Loss' => 'Loss',
        'Rain' => 'Rain',
        'Rain1' => 'Rain1',
        'Push' => 'Push',
        'Ghost' => 'Ghost',
    ],

    /*
    | Sentinel rows are not teams. They carry the board date in `type` and the
    | week W-L strings in `category` / `mrt` / `one_loss` / `two_loss`, so the
    | grid must never treat them as ordinary rows.
    */
    'sentinel_team_ids' => [
        'ats' => 506,
        'ou' => 507,
    ],

    /*
    | Columns every board table shares, and which of those the admin may write.
    | `Game_Number` is capitalised in the DB and is a hand-typed sort key, not
    | a sportsbook rotation number.
    */
    'editable_fields' => [
        'mrt',
        'one_loss',
        'two_loss',
        'type',
        'the_category',
        'line',
        'avg_line',
        'avg_ldiff',
        'ytd',
        'Game_Number',
    ],

    /*
    | Fields that hold a team id rather than free text. The legacy admin showed
    | these as a team dropdown labelled "Select Opponent", so the new admin does
    | too. `play_on` is the foe, and only nbamins carries the column.
    */
    'team_fields' => ['play_on'],

    'sports' => [

        'nfl' => [
            'label' => 'NFL',
            'table' => 'nflmins',
            'public_url' => '/nfl2mins',
            // How this sport is labelled in the alltimes win-loss ledger. The
            // ledger uses the college names (NCAAF / NCAAB), not CFB / CBB.
            'ledger_league' => 'NFL',
            'sport_id' => 1,
            'league_id' => 1,
            // The legacy admin restricts the team picker to this list. These are
            // `teams.team_id` values, NOT `teams.id`; the board rows and the
            // team fields store `teams.id`, so never compare the two directly.
            'team_ids' => [
                20, 17, 18, 19, 3, 4, 2, 1, 22, 24, 21, 23, 5, 7, 6, 8,
                26, 25, 28, 27, 11, 10, 9, 12, 32, 30, 31, 29, 16, 14, 13, 15, 16034,
            ],
            'extra_fields' => [],
            'sections' => [
                'ats' => ['The Good', 'The Bad', 'The Ugly', 'Misc'],
                'ou' => ['The Overs', 'The Unders', 'Misc_ou'],
            ],
        ],

        'nba' => [
            'label' => 'NBA',
            'table' => 'nbamins',
            'public_url' => '/nba2mins',
            'ledger_league' => 'NBA',
            'sport_id' => 2,
            'league_id' => 3,
            'team_ids' => [
                314, 311, 313, 316, 323, 338, 339, 337, 336, 334, 322, 321, 324, 502,
                318, 319, 320, 317, 315, 312, 332, 328, 3877, 333, 330, 327, 326, 331,
                325, 329, 2884,
            ],
            // NBA is the only board carrying these.
            'extra_fields' => ['play_on', 'ytd_date', 'ytd_win', 'ytd_loss'],
            'sections' => [
                'ats' => ['The Good', 'The Bad', 'The Ugly', 'Misc'],
                'ou' => ['The Overs', 'The Unders', 'Misc_ou'],
            ],
        ],

        'cfb' => [
            'label' => 'CFB',
            'table' => 'cfbmins',
            'public_url' => '/cfb2mins',
            'ledger_league' => 'NCAAF',
            'sport_id' => 1,
            'league_id' => 2,
            // No whitelist: the legacy admin offers every team in the league.
            'team_ids' => [],
            'extra_fields' => [],
            'sections' => [
                'ats' => ['The Good', 'The Bad', 'The Ugly', 'The TV Good', 'The TV Bad', 'Misc'],
                'ou' => ['The Overs', 'The Unders', 'Misc_ou'],
            ],
        ],

        'cbb' => [
            'label' => 'CBB',
            'table' => 'cbbmins',
            'public_url' => '/cbb2mins',
            'ledger_league' => 'NCAAB',
            'sport_id' => 2,
            'league_id' => 4,
            'team_ids' => [],
            'extra_fields' => [],
            'sections' => [
                'ats' => ['The Good', 'The Bad', 'The Ugly', 'The TV Good', 'The TV Bad', 'Misc'],
                'ou' => ['The Overs', 'The Unders', 'Misc_ou'],
            ],
        ],

    ],

    /*
    | Analyze defaults. The window is in weeks and is what the panel opens on.
    */
    'analyze' => [
        'default_weeks' => 4,
        'max_weeks' => 26,
        'min_repeats' => 2,
    ],
];
