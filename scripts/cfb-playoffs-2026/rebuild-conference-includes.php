<?php

/**
 * Rebuild /cfbplayoffs2026 conference team includes from CfbConferenceRepository:
 * A–Z by label within each conference, conference header every 4 teams.
 *
 * Usage: php scripts/cfb-playoffs-2026/rebuild-conference-includes.php
 */

$root = dirname(__DIR__, 2);
require $root . '/vendor/autoload.php';
$app = require $root . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$repo = app(\App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::class);
$pagePath = $root . '/resources/views/pages/cfbplayoffs2026.blade.php';
$page = file_get_contents($pagePath);
if ($page === false) {
    fwrite(STDERR, "Cannot read page\n");
    exit(1);
}

$bladeDir = $root . '/resources/views/pages/sub-tables-cfb-2026';
$missing = [];

function includeBlock(string $key): string
{
    $vars = "['data' => \$weatherData['{$key}'] ?? null,\n"
        . "       'games'   => \$games['{$key}'] ?? [],'teamStats' => \$teamStats['{$key}'] ?? [],'situational' => \$situational['{$key}'] ?? [], 'injuries' => \$injuriesData['{$key}'] ?? null, 'margins' => \$marginsData['{$key}'] ?? [], 'tendencies' => \$tendenciesData['{$key}'] ?? null]";

    return "        <div class=\"cfb-team-bundle\" data-cfb-conference=\"__CONF__\">\n"
        . "        @include('pages.sub-tables-cfb-2026.{$key}', {$vars})\n"
        . "        </div>\n";
}

function headerBlock(string $confId, int $n): string
{
    $bannerId = 'cfb-conf-banner-' . $confId . '-' . $n;

    return "        <div class=\"column-span-every-division is-hidden\" data-cfb-conference-banner=\"{$confId}\" data-cfb-live-wings=\"1\">\n"
        . "            @include('pages.cfb-playoffs-2026.conference-header', [\n"
        . "                'wingsKey' => 'one',\n"
        . "                'bannerId' => '{$bannerId}',\n"
        . "                'bindLiveWings' => true,\n"
        . "                'stats' => null,\n"
        . "                'scoreConfId' => '{$confId}',\n"
        . "                'scoreChunk' => {$n},\n"
        . "            ])\n"
        . "        </div>\n";
}

$out = '';
$confMeta = [];
foreach ($repo->all() as $c) {
    if (!empty($c['is_playoff'])) {
        continue;
    }
    $confMeta[$c['id']] = $c;
}

// Order matches ConfListAlphabet_2026 (USA last after SBT)
$order = ['aac', 'acc', 'big12', 'big10', 'indep', 'mac', 'mwc', 'pac10', 'sec', 'sbt', 'usa'];
$byConf = $repo->teamsByConference();

foreach ($order as $confId) {
    if (!isset($byConf[$confId])) {
        continue;
    }
    $teams = $byConf[$confId];
    usort($teams, function ($a, $b) use ($repo) {
        return strcasecmp($repo->teamLabel($a), $repo->teamLabel($b));
    });

    $out .= "\n        {{-- Conference: {$confId} (A–Z, header every 4 after top banner) --}}\n";
    $headerN = 0;
    $visibleIndex = 0;
    foreach ($teams as $key) {
        if (!is_file($bladeDir . '/' . $key . '.blade.php')) {
            $missing[] = "{$confId}/{$key}";
            continue;
        }
        // Keep the shared top banner for the first 4; insert a repeat before 5, 9, 13…
        if ($visibleIndex > 0 && $visibleIndex % 4 === 0) {
            $headerN++;
            $out .= headerBlock($confId, $headerN);
        }
        $out .= str_replace('__CONF__', $confId, includeBlock($key));
        $visibleIndex++;
    }
}

$out .= "\n        <div class=\"column-span-every-division cfb-conf-empty is-hidden\" data-cfb-empty-state>\n"
    . "            <p data-cfb-empty-copy>Teams for this conference are being added.</p>\n"
    . "        </div>\n";

$startMarker = '{{-- Conference: aac';
$endMarker = '        <div class="column-span-every-division cfb-conf-empty is-hidden" data-cfb-empty-state>';

$startPos = strpos($page, $startMarker);
$endPos = strpos($page, $endMarker);
if ($startPos === false || $endPos === false || $endPos <= $startPos) {
    fwrite(STDERR, "Cannot locate conference include block markers\n");
    exit(1);
}

// Replace through the end of the empty-state block only; keep container closes + scripts.
$endClose = strpos($page, '</div>', $endPos);
if ($endClose === false) {
    fwrite(STDERR, "Cannot find empty-state close\n");
    exit(1);
}
$endClose += strlen('</div>');

$newPage = substr($page, 0, $startPos) . ltrim($out) . "\n\n" . substr($page, $endClose);
file_put_contents($pagePath, $newPage);

echo "Rebuilt conference includes in cfbplayoffs2026.blade.php\n";
if ($missing) {
    echo "MISSING blades skipped:\n - " . implode("\n - ", $missing) . "\n";
    exit(2);
}
echo "OK\n";
