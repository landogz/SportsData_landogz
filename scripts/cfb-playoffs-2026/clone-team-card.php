<?php

/**
 * Clone GEORGIA-TECH 2026 Q3 G1/G2 card onto another CFB team.
 * Usage: php scripts/cfb-playoffs-2026/clone-team-card.php
 */

$root = dirname(__DIR__, 2);
$src = $root . '/resources/views/pages/sub-tables-cfb-2026/GEORGIA-TECH.blade.php';
$destDir = $root . '/resources/views/pages/sub-tables-cfb-2026';

$teams = [
    [
        'key' => 'BOSTON-COLLEGE',
        'display' => 'Boston College',
        'header' => 'BOSTON COLLEGE EAGLES',
        'short' => 'EAGLES',
        'compact' => 'bostoncollege',
        'kebab' => 'boston-college',
        'accent' => '#98002E',
        'secondary' => '#000000',
        'teamId' => 70,
        'helmet' => 'bostoncollege.png',
    ],
    [
        'key' => 'CALIFORNIA',
        'display' => 'California',
        'header' => 'CALIFORNIA GOLDEN BEARS',
        'short' => 'BEARS',
        'compact' => 'california',
        'kebab' => 'california',
        'accent' => '#003262',
        'secondary' => '#FDB515',
        'teamId' => 100,
        'helmet' => 'california.png',
        'darkTextOnSecondary' => true,
    ],
    [
        'key' => 'DUKE',
        'display' => 'Duke',
        'header' => 'DUKE BLUE DEVILS',
        'short' => 'DEVILS',
        'compact' => 'duke',
        'kebab' => 'duke',
        'accent' => '#003087',
        'secondary' => '#003087',
        'teamId' => 41,
        'helmet' => 'duke.png',
    ],
    [
        'key' => 'FLORIDA-STATE',
        'display' => 'Florida State',
        'header' => 'FLORIDA STATE SEMINOLES',
        'short' => 'NOLES',
        'compact' => 'floridastate',
        'kebab' => 'florida-state',
        'accent' => '#782F40',
        'secondary' => '#CEB888',
        'teamId' => 33,
        'helmet' => 'floridastate.png',
        'darkTextOnSecondary' => true,
    ],
    [
        'key' => 'LOUISVILLE',
        'display' => 'Louisville',
        'header' => 'LOUISVILLE CARDINALS',
        'short' => 'CARDS',
        'compact' => 'louisville',
        'kebab' => 'louisville',
        'accent' => '#AD0000',
        'secondary' => '#000000',
        'teamId' => 74,
        'helmet' => 'louisville.png',
    ],
    [
        'key' => 'NC-STATE',
        'display' => 'NC State',
        'header' => 'NC STATE WOLFPACK',
        'short' => 'PACK',
        'compact' => 'ncstate',
        'kebab' => 'nc-state',
        'accent' => '#CC0000',
        'secondary' => '#000000',
        'teamId' => 34,
        'helmet' => 'ncstate.png',
    ],
    [
        'key' => 'NORTH-CAROLINA',
        'display' => 'North Carolina',
        'header' => 'NORTH CAROLINA TAR HEELS',
        'short' => 'HEELS',
        'compact' => 'northcarolina',
        'kebab' => 'north-carolina',
        'accent' => '#7BAFD4',
        'secondary' => '#13294B',
        'teamId' => 36,
        'helmet' => 'northcarolina.png',
        'darkTextOnAccent' => true,
    ],
    [
        'key' => 'PITTSBURGH',
        'display' => 'Pittsburgh',
        'header' => 'PITTSBURGH PANTHERS',
        'short' => 'PANTHERS',
        'compact' => 'pittsburgh',
        'kebab' => 'pittsburgh',
        'accent' => '#003594',
        'secondary' => '#000000',
        'teamId' => 66,
        'helmet' => 'pittsburgh.png',
    ],
    [
        'key' => 'STANFORD',
        'display' => 'Stanford',
        'header' => 'STANFORD CARDINAL',
        'short' => 'CARDINAL',
        'compact' => 'stanford',
        'kebab' => 'stanford',
        'accent' => '#8C1515',
        'secondary' => '#4D4F53',
        'teamId' => 106,
        'helmet' => 'stanford.png',
    ],
    [
        'key' => 'SYRACUSE',
        'display' => 'Syracuse',
        'header' => 'SYRACUSE ORANGE',
        'short' => 'ORANGE',
        'compact' => 'syracuse',
        'kebab' => 'syracuse',
        'accent' => '#F76900',
        'secondary' => '#000E54',
        'teamId' => 69,
        'helmet' => 'syracuse.png',
    ],
    [
        'key' => 'VIRGINIA',
        'display' => 'Virginia',
        'header' => 'VIRGINIA CAVALIERS',
        'short' => 'CAVS',
        'compact' => 'virginia',
        'kebab' => 'virginia',
        'accent' => '#232D4B',
        'secondary' => '#F84C1E',
        'teamId' => 39,
        'helmet' => 'virginia.png',
    ],
    [
        'key' => 'VIRGINIA-TECH',
        'display' => 'Virginia Tech',
        'header' => 'VIRGINIA TECH HOKIES',
        'short' => 'HOKIES',
        'compact' => 'virginiatech',
        'kebab' => 'virginia-tech',
        'accent' => '#630031',
        'secondary' => '#CF4420',
        'teamId' => 67,
        'helmet' => 'virginiatech.png',
    ],
    [
        'key' => 'WAKE-FOREST',
        'display' => 'Wake Forest',
        'header' => 'WAKE FOREST DEMON DEACONS',
        'short' => 'DEACS',
        'compact' => 'wakeforest',
        'kebab' => 'wake-forest',
        'accent' => '#9E7E38',
        'secondary' => '#000000',
        'teamId' => 40,
        'helmet' => 'wakeforest.png',
        'darkTextOnAccent' => true,
    ],
];

$template = file_get_contents($src);
if ($template === false) {
    fwrite(STDERR, "Cannot read template\n");
    exit(1);
}

foreach ($teams as $team) {
    $html = $template;

    $repl = [
        'GEORGIA-TECH' => $team['key'],
        'Georgia Tech' => $team['display'],
        'GEORGIA TECH BEES' => $team['header'],
        'toggleColumnsgeorgiatech' => 'toggleColumns' . $team['compact'],
        'cfb-georgia-tech' => 'cfb-' . $team['kebab'],
        'georgiatechendencies' => $team['compact'] . 'endencies',
        'georgiatech.png' => $team['helmet'],
        'georgiatech' => $team['compact'],
        'georgia-tech' => $team['kebab'],
        'BEES' => $team['short'],
        '#B3A369' => strtoupper($team['accent']),
        '#003057' => strtoupper($team['secondary']),
        "'teamId'          => 37" => "'teamId'          => " . $team['teamId'],
    ];

    $html = str_replace(array_keys($repl), array_values($repl), $html);

    if (!empty($team['darkTextOnAccent'])) {
        $html = str_replace(
            [
                '.cfb-' . $team['kebab'] . '-q3-row .cfb-mode-tab.is-active {
        color: #fff;',
                '.cfb-' . $team['kebab'] . '-g-tab.is-active h6 {
        color: #fff !important;',
            ],
            [
                '.cfb-' . $team['kebab'] . '-q3-row .cfb-mode-tab.is-active {
        color: #000;',
                '.cfb-' . $team['kebab'] . '-g-tab.is-active h6 {
        color: #000 !important;',
            ],
            $html
        );
        $html = str_replace(
            "background: " . strtoupper($team['accent']) . ";\n        color: #fff;",
            "background: " . strtoupper($team['accent']) . ";\n        color: #000;",
            $html
        );
    }

    if (!empty($team['darkTextOnSecondary'])) {
        $html = preg_replace(
            '/(\.dark-red-light-brown-table-' . preg_quote($team['compact'], '/') . ' table tbody tr \.first-column \{[\s\S]*?)color: white;/',
            '$1color: #000;',
            $html,
            1
        );
    }

    $path = $destDir . '/' . $team['key'] . '.blade.php';
    file_put_contents($path, $html);
    echo "Wrote {$team['key']}\n";
}
