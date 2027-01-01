<?php

/**
 * Admin mega-menu catalog — keep in sync with the sidebar in auth/layouts.blade.php.
 *
 * Each item:
 * - label (required)
 * - route (named route) OR url (path/absolute)
 * - icon (optional Bootstrap Icons class without "bi ")
 * - keywords (optional search aliases)
 * - gate (optional): 'mailbox' = email allowlist
 */
return [
    'mailbox_emails' => [
        'rolan.benavidez@gmail.com',
    ],

    'groups' => [
        [
            'key' => 'home',
            'label' => 'Admin Home',
            'icon' => 'bi-speedometer2',
            'items' => [
                [
                    'label' => 'Admin Home',
                    'route' => 'dashboard',
                    'icon' => 'bi-speedometer2',
                    'keywords' => ['dashboard', 'ops', 'home'],
                ],
            ],
        ],
        [
            // Spans all four sports, so it sits on its own rather than under one.
            'key' => 'twomins',
            'label' => '2 MINS',
            'icon' => 'bi-clock-history',
            'items' => [
                [
                    'label' => '2 Mins Admin',
                    'route' => 'twomins-admin.index',
                    'icon' => 'bi-grid-3x3-gap',
                    'keywords' => ['2mins', '2 mins', 'admin', 'board', 'nfl', 'nba', 'cfb', 'cbb', 'sections', 'analyze'],
                ],
            ],
        ],
        [
            'key' => 'starshiip',
            'label' => 'Starshiip',
            'icon' => 'bi-rocket-takeoff',
            'items' => [
                [
                    'label' => 'Job Jar',
                    'route' => 'job-jar.index',
                    'icon' => 'bi-briefcase',
                    'keywords' => ['starshiip', 'job jar', 'ticket', 'coach', 'magic', 'claude', 'daily', 'mjr', 'wishlist'],
                ],
            ],
        ],
        [
            'key' => 'nba',
            'label' => 'NBA',
            'icon' => 'bi-layout-text-window-reverse',
            'items' => [
                // Legacy admin forms restored as Old / Reference (teaching / manual filter).
                ['label' => 'NBA 2 mins (Old / Reference)', 'route' => 'nba2mins.index', 'icon' => 'bi-clock-history', 'keywords' => ['nba', '2mins', 'old', 'reference', 'ats']],
                ['label' => 'NBA 2 minsou (Old / Reference)', 'route' => 'sousettings', 'icon' => 'bi-clock-history', 'keywords' => ['nba', '2mins', 'old', 'reference', 'ou']],
                ['label' => 'CBB 2 mins (Old / Reference)', 'route' => 'cbbsettings', 'icon' => 'bi-clock-history', 'keywords' => ['cbb', '2mins', 'old', 'reference', 'ats']],
                ['label' => 'CBB 2 minsou (Old / Reference)', 'route' => 'cbbsousettings', 'icon' => 'bi-clock-history', 'keywords' => ['cbb', '2mins', 'old', 'reference', 'ou']],
                ['label' => 'NBA 4 Core', 'route' => 'nba4', 'icon' => 'bi-card-list', 'keywords' => ['nba', '4core', '4 core']],
                ['label' => 'WBA 4 Core', 'route' => 'wnba4', 'icon' => 'bi-card-list', 'keywords' => ['wnba', 'wba', '4core']],
                ['label' => 'CBB 4 Core', 'route' => 'cbb4', 'icon' => 'bi-card-list', 'keywords' => ['cbb', '4core']],
                ['label' => 'CBB Upcoming Games', 'route' => 'cbbgames.index', 'icon' => 'bi-card-list', 'keywords' => ['cbb', 'schedule', 'games']],
            ],
        ],
        [
            'key' => 'cbb_schedule_builder',
            'label' => 'Schedule Builder',
            'icon' => 'bi-upload',
            'items' => [
                [
                    'label' => 'Schedule Builder',
                    'route' => 'cbb-schedule-builder.index',
                    'icon' => 'bi-upload',
                    'keywords' => ['cbb', 'nba', 'cfb', 'nfl', 'schedule', 'builder', 'import', 'diana', 'msg', 'logs lite', '4dd'],
                ],
            ],
        ],
        [
            'key' => 'blogs',
            'label' => 'Blogs',
            'icon' => 'bi-grid',
            'items' => [
                [
                    'label' => 'Blogs',
                    'url' => '/blogs/list',
                    'icon' => 'bi-grid',
                    'keywords' => ['blog', 'posts'],
                ],
            ],
        ],
        [
            'key' => 'mlb',
            'label' => 'MLB',
            'icon' => 'bi-layout-text-window-reverse',
            'items' => [
                ['label' => 'MLB2Mins', 'route' => 'mlbsettings', 'icon' => 'bi-card-list', 'keywords' => ['mlb', '2mins']],
                ['label' => 'MLB 2026 Dashboard', 'route' => 'mlb2026.admin', 'icon' => 'bi-graph-up', 'keywords' => ['mlb', '2026', 'matrix']],
            ],
        ],
        [
            'key' => 'nfl',
            'label' => 'NFL',
            'icon' => 'bi-layout-text-window-reverse',
            'items' => [
                // Legacy admin forms restored as Old / Reference (teaching / manual filter).
                ['label' => 'NFL 2 mins (Old / Reference)', 'route' => 'nflsettings', 'icon' => 'bi-clock-history', 'keywords' => ['nfl', '2mins', 'old', 'reference', 'ats']],
                ['label' => 'NFL 2 minsou (Old / Reference)', 'route' => 'nflsousettings', 'icon' => 'bi-clock-history', 'keywords' => ['nfl', '2mins', 'old', 'reference', 'ou']],
                ['label' => 'NFL 4 Core', 'route' => 'nfl4', 'icon' => 'bi-card-list', 'keywords' => ['nfl', '4core']],
                ['label' => 'Header Wings', 'route' => 'headerWings', 'icon' => 'bi-card-list', 'keywords' => ['nfl', 'wings', 'header']],
                ['label' => 'NFL Schedules', 'route' => 'nflgames.index', 'icon' => 'bi-calendar-event', 'keywords' => ['nfl', 'schedule', 'games']],
                ['label' => 'NFL ATS Results vs All Foes', 'route' => 'nflAtsResults', 'icon' => 'bi-bar-chart', 'keywords' => ['nfl', 'ats']],
                ['label' => 'NFL ATS Results vs Division', 'route' => 'nflAtsResults.divIndex', 'icon' => 'bi-bar-chart', 'keywords' => ['nfl', 'ats', 'division']],
                ['label' => 'NFL Team Header Stats', 'route' => 'nflHeaderStats', 'icon' => 'bi-bar-chart', 'keywords' => ['nfl', 'header', 'stats']],
                ['label' => 'Qx ATS Header', 'route' => 'nflQuarterlyStats', 'icon' => 'bi-layers', 'keywords' => ['nfl', 'qx', 'quarter']],
                ['label' => 'Tendencies & Results', 'route' => 'nflTendencies', 'icon' => 'bi-graph-up', 'keywords' => ['nfl', 'tendencies']],
            ],
        ],
        [
            'key' => 'cfb',
            'label' => 'CFB',
            'icon' => 'bi-layout-text-window-reverse',
            'items' => [
                // Legacy admin forms restored as Old / Reference (teaching / manual filter).
                ['label' => 'CFB 2 mins (Old / Reference)', 'route' => 'cfbsettings', 'icon' => 'bi-clock-history', 'keywords' => ['cfb', '2mins', 'old', 'reference', 'ats']],
                ['label' => 'CFB 2 minsou (Old / Reference)', 'route' => 'cfbsousettings', 'icon' => 'bi-clock-history', 'keywords' => ['cfb', '2mins', 'old', 'reference', 'ou']],
                ['label' => 'CFB 4 Core', 'route' => 'cfb4', 'icon' => 'bi-card-list', 'keywords' => ['cfb', '4core']],
                ['label' => 'TOP 24', 'route' => 'cfbTop24', 'icon' => 'bi-trophy', 'keywords' => ['cfb', 'top24', 'tv']],
                ['label' => 'CFB Header Wings', 'route' => 'cfbHeaderWings', 'icon' => 'bi-table', 'keywords' => ['cfb', 'wings', 'header']],
                ['label' => 'CFB Schedules', 'route' => 'cbfgames.index', 'icon' => 'bi-card-list', 'keywords' => ['cfb', 'schedule', 'games']],
                ['label' => 'ATS Results vs All Foes', 'route' => 'cfbAtsResults', 'icon' => 'bi-table', 'keywords' => ['cfb', 'ats']],
                ['label' => 'ATS Results vs Conference Foes', 'route' => 'cfbAtsResults.confIndex', 'icon' => 'bi-table', 'keywords' => ['cfb', 'ats', 'conference']],
                ['label' => 'vs CFB Playoff Teams', 'route' => 'cfbAtsResults.playoffIndex', 'icon' => 'bi-table', 'keywords' => ['cfb', 'playoff']],
                ['label' => 'Team Header Stats', 'route' => 'cfbHeaderStats', 'icon' => 'bi-bar-chart', 'keywords' => ['cfb', 'header', 'stats']],
                ['label' => 'Qx ATS Header', 'route' => 'cfbQ3Header', 'icon' => 'bi-layers', 'keywords' => ['cfb', 'qx', 'quarter']],
                ['label' => 'Tendencies & Results', 'route' => 'cfbTendencies', 'icon' => 'bi-graph-up', 'keywords' => ['cfb', 'tendencies']],
            ],
        ],
        [
            'key' => 'alltime',
            'label' => 'ALL TIME',
            'icon' => 'bi-layout-text-window-reverse',
            'items' => [
                ['label' => 'Marquee', 'route' => 'spotlight_alltime', 'icon' => 'bi-card-list', 'keywords' => ['marquee', 'spotlight']],
                ['label' => 'SDXPerts', 'route' => 'sdxperts', 'icon' => 'bi-card-list', 'keywords' => ['sdxperts', 'experts']],
                ['label' => '2 MINUTES - OVERALL', 'route' => 'twominutes_overall', 'icon' => 'bi-card-list', 'keywords' => ['2mins', 'overall']],
                ['label' => '2MINS FROM 4D', 'route' => 'twominutes-4d.index', 'icon' => 'bi-table', 'keywords' => ['4d', '2mins', 'ingest', 'import']],
                ['label' => '4 CORE FOOTBALL', 'route' => 'fourcore_football', 'icon' => 'bi-card-list', 'keywords' => ['4core', 'football']],
                ['label' => '4 CORE NBA', 'route' => 'fourcore_nba', 'icon' => 'bi-card-list', 'keywords' => ['4core', 'nba']],
                ['label' => '4 CORE WNBA', 'route' => 'fourcore_wnba', 'icon' => 'bi-card-list', 'keywords' => ['4core', 'wnba']],
                ['label' => '4 CORE CBB', 'route' => 'fourcore_cbb', 'icon' => 'bi-card-list', 'keywords' => ['4core', 'cbb']],
                ['label' => 'NBA - ALL TIME', 'route' => 'alltime_nba', 'icon' => 'bi-card-list', 'keywords' => ['nba', 'alltime']],
                ['label' => 'MLB - ALL TIME', 'route' => 'alltime_mlb', 'icon' => 'bi-card-list', 'keywords' => ['mlb', 'alltime']],
            ],
        ],
        [
            'key' => 'settings',
            'label' => 'Settings',
            'icon' => 'bi-gear',
            'items' => [
                ['label' => 'User Accounts', 'route' => 'users.index', 'icon' => 'bi-people', 'keywords' => ['users', 'members', 'accounts']],
                ['label' => 'Promo Codes', 'route' => 'member-promo-codes.index', 'icon' => 'bi-ticket-perforated', 'keywords' => ['promo', 'codes', 'member', 'early', 'week15']],
                ['label' => 'Home Settings', 'route' => 'home.settings', 'icon' => 'bi-house-door', 'keywords' => ['home', 'settings']],
                ['label' => "BOBO's", 'route' => 'bobos.index', 'icon' => 'bi-stars', 'keywords' => ['bobo', 'bobos']],
                ['label' => 'Romper Lobby', 'route' => 'romper-lobby.marquee-heroes', 'icon' => 'bi-door-open', 'keywords' => ['romper', 'marquee', 'lobby']],
                ['label' => 'Edit Teams', 'route' => 'teams.index', 'icon' => 'bi-shield-shaded', 'keywords' => ['teams']],
                ['label' => 'Email List', 'route' => 'email-list.index', 'icon' => 'bi-envelope-at', 'keywords' => ['email', 'list']],
                ['label' => 'Email Sender', 'route' => 'email-sender.index', 'icon' => 'bi-send', 'keywords' => ['email', 'sender', 'bulk']],
                ['label' => 'Custom Email Preview', 'route' => 'email-custom', 'icon' => 'bi-envelope-paper-heart', 'keywords' => ['email', 'custom', 'preview']],
            ],
        ],
        [
            'key' => 'insidescore',
            'label' => 'Insidescore',
            'icon' => 'bi-layout-text-window-reverse',
            'items' => [
                ['label' => 'Corrlinks Accounts', 'route' => 'corrlinks-accounts.index', 'icon' => 'bi-person-badge', 'keywords' => ['corrlinks', 'insidescore']],
                ['label' => 'Inmate Facilities', 'route' => 'inmate-facilities.index', 'icon' => 'bi-building', 'keywords' => ['inmate', 'facility', 'facilities']],
                ['label' => 'Inmate Accounts', 'route' => 'inmate-accounts.index', 'icon' => 'bi-person-lines-fill', 'keywords' => ['inmate', 'renewals', 'sub exp', 'accounts']],
                ['label' => 'Inmate Exchange', 'route' => 'inmate-exchange.index', 'icon' => 'bi-play-btn', 'keywords' => ['inmate', 'exchange', 'generate']],
                ['label' => 'Live Chat', 'route' => 'live-chat.admin.index', 'icon' => 'bi-chat-dots', 'keywords' => ['chat', 'live']],
            ],
        ],
        [
            'key' => 'mailbox',
            'label' => 'Mailbox',
            'icon' => 'bi-envelope',
            'gate' => 'mailbox',
            'items' => [
                ['label' => 'New Message', 'route' => 'mailbox.create', 'icon' => 'bi-envelope-plus', 'keywords' => ['mail', 'compose'], 'gate' => 'mailbox'],
                ['label' => 'Draft Messages', 'route' => 'mailbox.drafts', 'icon' => 'bi-file-earmark-text', 'keywords' => ['mail', 'drafts'], 'gate' => 'mailbox'],
                ['label' => 'Sent Messages', 'route' => 'mailbox.sent', 'icon' => 'bi-send-check', 'keywords' => ['mail', 'sent'], 'gate' => 'mailbox'],
            ],
        ],
    ],
];
