<?php

/**
 * Clone GEORGIA-TECH for North Dakota State + San José State (MWC 2026).
 * Usage: php scripts/cfb-playoffs-2026/clone-mwc-missing.php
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
        'key' => 'NORTH-DAKOTA-ST',
        'display' => 'North Dakota State',
        'header' => 'NORTH DAKOTA STATE BISON',
        'short' => 'BISON',
        'compact' => 'northdakotast',
        'kebab' => 'north-dakota-st',
        'accent' => '#0A5640',
        'secondary' => '#FFC72C',
        'teamId' => 3399, // DB label "No Dakota State"
        'helmet' => 'northdakotast.png',
        'darkTextOnSecondary' => true,
    ],
    [
        'key' => 'SAN-JOSE-ST',
        'display' => 'San Jose State',
        'header' => 'SAN JOSE STATE SPARTANS',
        'short' => 'SPARTANS',
        'compact' => 'sanjosest',
        'kebab' => 'san-jose-st',
        'accent' => '#0055A2',
        'secondary' => '#E5A823',
        'teamId' => 131,
        'helmet' => 'sanjosest.png',
        'darkTextOnSecondary' => true,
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
