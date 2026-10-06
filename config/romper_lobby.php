<?php

return [
    // Lobby chrome. The lobby reads as a command center rather than the
    // Romper Room; that personality moves to Live Chat / Locker Room later.
    'chrome' => [
        'eyebrow' => 'SportsData Odds',
        'title' => "Today's Lobby",
        'footnote' => 'SPORTSDATA ODDS · COMMAND CENTER',
    ],

    /*
     | Twenty-four hour hue, in eight segments from midnight round to night.
     |
     | Each segment carries one HSL hue angle; saturation and lightness are
     | fixed per role in CSS, so the whole palette retunes by editing one
     | number. The defaults track a sky arc anchored on the brand accents:
     | 43 is the brand gold, 18 the brand orange, 0 the loss red and 213 the
     | navy. Hours are [start, end) in Eastern time and must tile 0-24.
     |
     | Headers only. The weather box opts out and stays a neutral billboard.
     */
    'dayparts' => [
        ['key' => 'midnight', 'label' => 'Midnight', 'start' => 0, 'hue' => 222],
        ['key' => 'dawn', 'label' => 'Dawn', 'start' => 5, 'hue' => 276],
        ['key' => 'morning', 'label' => 'Morning', 'start' => 8, 'hue' => 33],
        ['key' => 'midday', 'label' => 'Midday', 'start' => 11, 'hue' => 43],
        ['key' => 'afternoon', 'label' => 'Afternoon', 'start' => 14, 'hue' => 18],
        ['key' => 'dusk', 'label' => 'Dusk', 'start' => 17, 'hue' => 0],
        ['key' => 'evening', 'label' => 'Evening', 'start' => 20, 'hue' => 315],
        ['key' => 'night', 'label' => 'Night', 'start' => 22, 'hue' => 240],
    ],

    // 'auth' => true hides a feed from guests, for links behind the login wall.
    'feeds' => [
        ['label' => 'CFB Playoffs', 'url' => '/cfbplayoffs2026', 'icon' => '🏈'],
        ['label' => 'NFL Touchdown', 'url' => '/nfltouchdown2026', 'icon' => ''],
        ['label' => '4 Core', 'url' => '/fourcore_football', 'icon' => '🔥', 'auth' => true],
    ],
    // Fallback only when the odds table has no spread rows (same source as /odds).
    'live_odds' => [
        ['label' => 'Denver Nuggets -4.5', 'line' => '-4.5', 'url' => '/odds', 'league_id' => 3],
        ['label' => 'Boston Celtics -3', 'line' => '-3', 'url' => '/odds', 'league_id' => 3],
    ],
    'live_odds_url' => '/odds',
    'live_odds_sportsbook' => 158,
    // Auto-rotate pack interval (ms) — same idea as NFL/CFB scoreboard, ~20s per Game Odds view.
    'live_odds_rotate_ms' => 20000,
    // Per-league pack quotas for Live and Yday (NFL 1 · NBA 2 · NHL 2).
    'live_odds_packs' => [
        1 => 1, // NFL
        3 => 2, // NBA
        7 => 2, // NHL
    ],
    'live_odds_league_ids' => [1, 3, 7],
    'live_odds_league_logos' => [
        1 => ['league' => 'NFL', 'logo' => 'img/logos/NFL.png'],
        2 => ['league' => 'CFB', 'logo' => 'img/logos/ncaafb_logo.png'],
        3 => ['league' => 'NBA', 'logo' => 'img/logos/nba.png'],
        4 => ['league' => 'NCAAB', 'logo' => 'img/logos/ncaab.png'],
        7 => ['league' => 'NHL', 'logo' => 'img/logos/nhl.png'],
        8 => ['league' => 'WNBA', 'logo' => 'img/logos/wnba.png'],
    ],
    'live_picks' => [
        ['label' => 'Marquee Lock', 'url' => '/picks', 'time' => '4:20m'],
    ],
    'live_picks_brand' => 'SPORTSDATA EXPERTS',
    'buzz' => [
        'greeting' => '🌅 Good Morning Everyone 🌿 Taco Tue, March 17th 🍀',
        'body' => "An Absolute Double Mint Double Take on this Taco Tuesday… Happy St. Patrick's Day Everyone (( Irish & All - Green Eggs & Ham !! ))\n\nThe 🐊 Gators are feeling the Heat — Vanderbilt train wreak beatdown last week. Florida HC:\n\n\"If we have to run into that issue, there's worse problems in the world\" Gators HC Todd Golden said earlier this week.\n\n\"[But] I would enjoy somebody else in Houston [rather] than Houston.\"\n\nHouston… Do we have a problem? Florida finished the season 1-7 when trailing at the Half… guess who they came back to defeat 98-94 earlier in Tennessee 🌅\n\nPotential Toxic: Runaway train derailment — Sweet 16 Kiner… Mark Your Calendar",
        'icon' => '⚡',
        'ticker_left' => 'Real-Time Overview',
        'ticker_right' => 'Today · Tomorrow',
    ],
    'marquee' => [
        // When true, red band + score come from last night's ESPN games/news.
        // Save Marquee to Lobby with custom text turns auto_copy off.
        'auto_copy' => true,
        'score' => 'Check today\'s top play',
        'body' => 'Fever Fuels Storms Ire winning by 10 pulling away from the Seattle in the late stages of the 4th quarter to cash',
        'odds' => '+450',
        'streak' => '12-1',
        'trend' => '98% UP',
        'badge' => 'LIVE MARQUEE',
        'hero_image' => 'img/romper-lobby/marquee-hero.jpg',
        'hero_images' => [
            'img/romper-lobby/marquee-hero.jpg',
        ],
    ],
    'deep_dive' => [
        'philosophy' => 'Set',
        'cash_flow' => 'On Track',
    ],
    'matchups' => [
        'title' => "Today's Board",
        'subtitle' => 'Tap to expand',
        'url' => '/matchup',
    ],
    'analyzer' => [
        'title' => 'Club Access',
        'subtitle' => 'Member only',
        'url' => '/lobby',
        'badge' => 'BlackBook',
    ],
    'chat' => [
        'status' => 'VIP room active',
        'url' => '/live-chat',
    ],
];
