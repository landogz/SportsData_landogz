<?php

/**
 * Clone GEORGIA-TECH card for missing SEC 2026 teams.
 * Usage: php scripts/cfb-playoffs-2026/clone-sec-missing.php
 */

$root = dirname(__DIR__, 2);
$src = $root . '/resources/views/pages/sub-tables-cfb-2026/GEORGIA-TECH.blade.php';
$destDir = $root . '/resources/views/pages/sub-tables-cfb-2026';
$template = file_get_contents($src);
if ($template === false) {
    fwrite(STDERR, "Cannot read template\n");
    exit(1);
}

$teams = [
    [
        'key' => 'ARKANSAS',
        'display' => 'Arkansas',
        'header' => 'ARKANSAS RAZORBACKS',
        'short' => 'HOGS',
        'compact' => 'arkansas',
        'kebab' => 'arkansas',
        'accent' => '#9D2235',
        'secondary' => '#000000',
        'teamId' => 115,
        'helmet' => 'arkansas.png',
    ],
    [
        'key' => 'KENTUCKY',
        'display' => 'Kentucky',
        'header' => 'KENTUCKY WILDCATS',
        'short' => 'CATS',
        'compact' => 'kentucky',
        'kebab' => 'kentucky',
        'accent' => '#0033A0',
        'secondary' => '#FFFFFF',
        'teamId' => 109,
        'helmet' => 'kentucky.png',
        'darkTextOnSecondary' => true,
    ],
    [
        'key' => 'MISSISSIPPI-STATE',
        'display' => 'Mississippi State',
        'header' => 'MISSISSIPPI STATE BULLDOGS',
        'short' => 'DAWGS',
        'compact' => 'mississippistate',
        'kebab' => 'mississippi-state',
        'accent' => '#660000',
        'secondary' => '#FFFFFF',
        'teamId' => 118,
        'helmet' => 'mississippistate.png',
        'darkTextOnSecondary' => true,
    ],
    [
        'key' => 'VANDERBILT',
        'display' => 'Vanderbilt',
        'header' => 'VANDERBILT COMMODORES',
        'short' => 'DORES',
        'compact' => 'vanderbilt',
        'kebab' => 'vanderbilt',
        'accent' => '#866D4B',
        'secondary' => '#000000',
        'teamId' => 112,
        'helmet' => 'vanderbilt.png',
    ],
];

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

    if (!empty($team['darkTextOnSecondary'])) {
        $html = preg_replace(
            '/(\.dark-red-light-brown-table-' . preg_quote($team['compact'], '/') . ' table tbody tr \.first-column \{[\s\S]*?)color: white;/',
            '$1color: #000;',
            $html,
            1
        );
        $html = preg_replace(
            '/(\.border-dark-red-light-brown-solid-header-' . preg_quote($team['compact'], '/') . ' \{[\s\S]*?)color: white;/',
            '$1color: #000;',
            $html,
            1
        );
    }

    file_put_contents($destDir . '/' . $team['key'] . '.blade.php', $html);
    echo "Wrote {$team['key']}\n";
}

echo "Done\n";
