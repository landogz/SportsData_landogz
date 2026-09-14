<?php
/**
 * Wire all CFB Playoffs 2026 team cards to shared tendencies + results blocks.
 * Source of truth: team_situational_records via /cfb-tendencies (public G1/G2 × 3 paired slots).
 *
 * Usage: php scripts/cfb-playoffs-2026/wire-tendencies-blocks.php
 */

$root = dirname(__DIR__, 2) . '/resources/views/pages/sub-tables-cfb-2026';
$files = glob($root . '/*.blade.php') ?: [];
$updated = 0;
$skipped = [];
$errors = [];

/**
 * Find first line index matching $pattern (inclusive start).
 */
function findLine(array $lines, string $pattern, int $from = 0): int
{
    for ($i = $from; $i < count($lines); $i++) {
        if (preg_match($pattern, $lines[$i])) {
            return $i;
        }
    }
    return -1;
}

/**
 * Remove a contiguous line range [start, end] inclusive and insert $insert lines.
 *
 * @param  array<int, string>  $lines
 * @param  array<int, string>  $insert
 * @return array<int, string>
 */
function spliceLines(array $lines, int $start, int $end, array $insert): array
{
    return array_merge(
        array_slice($lines, 0, $start),
        $insert,
        array_slice($lines, $end + 1)
    );
}

foreach ($files as $path) {
    $name = basename($path);
    $src = file_get_contents($path);
    if ($src === false) {
        $errors[] = "$name: read failed";
        continue;
    }

    if (str_contains($src, "pages.cfb-playoffs-2026.tendencies-block")) {
        $skipped[] = "$name: already wired";
        continue;
    }

    if (!preg_match('/id="([a-z0-9-]+)-g1-column"/', $src, $mCol)) {
        $errors[] = "$name: missing g1-column id";
        continue;
    }
    $prefix = $mCol[1];

    if (!preg_match('/class="(cfb-[a-z0-9-]+-g-tabs)"/', $src, $mTabs)) {
        $errors[] = "$name: missing cfb-*-g-tabs class";
        continue;
    }
    $tabsClass = $mTabs[1];

    if (!preg_match('/function (toggleColumns\w+)\s*\(/', $src, $mFn)) {
        $errors[] = "$name: missing toggle function";
        continue;
    }
    $toggleFn = $mFn[1];

    if (!preg_match('/\b([a-z0-9-]+)-g1-header\b/', $src, $mHdr)) {
        $errors[] = "$name: missing g1-header class";
        continue;
    }
    $headerPrefix = $mHdr[1];

    if (!preg_match('/\b(cfb-[a-z0-9-]+-g-tab)\b/', $src, $mTabCls)) {
        $errors[] = "$name: missing cfb-*-g-tab class";
        continue;
    }
    $gTabClass = $mTabCls[1];

    $lines = preg_split("/\r\n|\n|\r/", $src);
    if ($lines === false) {
        $errors[] = "$name: split failed";
        continue;
    }

    // 1) Drop dead GData fallback @php block (if present).
    $fbStart = findLine($lines, '/Admin-managed lines \(cfb4s\.Gdata/');
    if ($fbStart >= 0) {
        // Walk back to @php
        $phpStart = $fbStart;
        while ($phpStart > 0 && !preg_match('/^\s*@php\s*$/', $lines[$phpStart])) {
            $phpStart--;
        }
        $phpEnd = findLine($lines, '/^\s*@endphp\s*$/', $fbStart);
        if ($phpStart >= 0 && $phpEnd > $phpStart) {
            $lines = spliceLines($lines, $phpStart, $phpEnd, []);
        }
    }

    // 2) Replace tendency panels (g1 + g2 blocks).
    $g1Start = findLine($lines, '/id="[^"]*(?:tendencies|endencies)-g1-data"/');
    $g2Start = findLine($lines, '/id="[^"]*(?:tendencies|endencies)-g2-data"/', max(0, $g1Start));
    if ($g1Start < 0 || $g2Start < 0) {
        $errors[] = "$name: missing g1/g2 tendency panels";
        continue;
    }
    // End of g2 panel: next line that is only closing div at same indent depth is hard;
    // find the closing </div> that appears after g2's last @endforeach.
    $g2EndForeach = findLine($lines, '/^\s*@endforeach\s*$/', $g2Start);
    if ($g2EndForeach < 0) {
        $errors[] = "$name: missing g2 @endforeach";
        continue;
    }
    $g2End = findLine($lines, '/^\s*<\/div>\s*$/', $g2EndForeach);
    if ($g2End < 0) {
        $errors[] = "$name: missing g2 closing div";
        continue;
    }

    $tendInsert = [
        "                @include('pages.cfb-playoffs-2026.tendencies-block', ['situational' => \$situational ?? [], 'tendIdPrefix' => '{$prefix}'])",
        '',
    ];
    $lines = spliceLines($lines, $g1Start, $g2End, $tendInsert);

    // 3) CFB public is G1/G2 only — do not inject G3.

    // 4) Replace results columns block with include.
    $tabsStart = findLine($lines, '/class="cfb-[a-z0-9-]+-g-tabs"/');
    if ($tabsStart < 0) {
        $errors[] = "$name: missing results tabs wrapper";
        continue;
    }
    // Find matching close: start after tabsStart, track depth of divs until depth returns to 0.
    $depth = 0;
    $tabsEnd = -1;
    for ($i = $tabsStart; $i < count($lines); $i++) {
        $open = preg_match_all('/<div\b/i', $lines[$i]);
        $close = preg_match_all('/<\/div>/i', $lines[$i]);
        $depth += $open - $close;
        if ($i > $tabsStart && $depth <= 0) {
            $tabsEnd = $i;
            break;
        }
    }
    if ($tabsEnd < 0) {
        $errors[] = "$name: could not find results tabs end";
        continue;
    }
    $resultsInsert = [
        "                @include('pages.cfb-playoffs-2026.results-block', ['situational' => \$situational ?? [], 'tendIdPrefix' => '{$prefix}', 'resultsTabsClass' => '{$tabsClass}'])",
    ];
    $lines = spliceLines($lines, $tabsStart, $tabsEnd, $resultsInsert);

    $out = implode("\n", $lines);

    // Locked copy stays G1 / G2
    $out = str_replace('>G1 / G2 / G3</h6>', '>G1 / G2</h6>', $out);

    // Normalize CSS selectors for tendency ids (G1/G2).
    $out = preg_replace(
        '/#([a-z0-9-]*?)(?:tendencies|endencies)-(g[12])-data/',
        '#' . $prefix . '-tendencies-$2-data',
        $out
    );

    // Replace toggle script.
    $script = <<<JS
<script>
function {$toggleFn}(selectedColumn) {
    const columns = {
        g1: document.getElementById('{$prefix}-g1-column'),
        g2: document.getElementById('{$prefix}-g2-column'),
    };
    const rows = {
        g1: [1,2,3].map(function (n) {
            return document.getElementById(n === 1 ? '{$prefix}-g1-data' : '{$prefix}-g1-data-' + n);
        }),
        g2: [1,2,3].map(function (n) {
            return document.getElementById(n === 1 ? '{$prefix}-g2-data' : '{$prefix}-g2-data-' + n);
        }),
    };
    const tendencies = {
        g1: document.getElementById('{$prefix}-tendencies-g1-data'),
        g2: document.getElementById('{$prefix}-tendencies-g2-data'),
    };
    const tabs = {
        g1: document.querySelector('.{$headerPrefix}-g1-header'),
        g2: document.querySelector('.{$headerPrefix}-g2-header'),
    };
    const keys = ['g1', 'g2'];
    if (keys.indexOf(selectedColumn) === -1) return;

    keys.forEach(function (key) {
        const on = key === selectedColumn;
        if (columns[key]) columns[key].classList.toggle('is-hidden', !on);
        (rows[key] || []).forEach(function (el) {
            if (el) el.style.display = on ? 'flex' : 'none';
        });
        if (tendencies[key]) tendencies[key].style.display = on ? 'block' : 'none';
        if (tabs[key]) {
            tabs[key].classList.toggle('is-active', on);
            tabs[key].setAttribute('aria-pressed', on ? 'true' : 'false');
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    {$toggleFn}('g1');
});
</script>
JS;

    $scriptReplaced = preg_replace(
        '/<script>\s*function ' . preg_quote($toggleFn, '/') . '\s*\(selectedColumn\)\s*\{.*?<\/script>/s',
        $script,
        $out,
        1,
        $scriptCount
    );
    if ($scriptCount !== 1) {
        $errors[] = "$name: script replace count=$scriptCount";
        continue;
    }
    $out = $scriptReplaced;

    // Sanity: no leftover foreach junk next to include
    if (preg_match('/tendencies-block[^\n]*\n\s*@endforeach/', $out)) {
        $errors[] = "$name: sanity failed — leftover @endforeach";
        continue;
    }
    if (!str_contains($out, 'pages.cfb-playoffs-2026.results-block')) {
        $errors[] = "$name: sanity failed — missing results include";
        continue;
    }

    file_put_contents($path, $out);
    $updated++;
    echo "OK  $name (prefix={$prefix})\n";
}

echo "\nUpdated: {$updated}\n";
echo 'Skipped: ' . count($skipped) . "\n";
foreach ($skipped as $s) {
    echo "  - $s\n";
}
echo 'Errors: ' . count($errors) . "\n";
foreach ($errors as $e) {
    echo "  ! $e\n";
}

exit(count($errors) > 0 ? 1 : 0);
