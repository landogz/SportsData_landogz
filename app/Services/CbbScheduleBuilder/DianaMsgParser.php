<?php

namespace App\Services\CbbScheduleBuilder;

/**
 * Diana MSG daily CBB file (TXT or stripped RTF).
 * Shape:
 *   MSG
 *   CBB    11.03.26
 *   611 Wofford   153.5  155  +1932   31  59  ...
 *   612 Tennessee -28    -24.5 -17000 34  90  ...
 */
class DianaMsgParser
{
    /**
     * @param  array<string, string>  $teams
     * @return list<array<string, mixed>>
     */
    public function parse(string $text, array $teams): array
    {
        $text = $this->stripRtf($text);
        $date = $this->extractDate($text);
        if ($date === '') {
            return [];
        }

        $sides = [];
        foreach (preg_split("/\r\n|\n|\r/", $text) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || ! preg_match('/^(\d{3})\s+(.+)$/', $line, $m)) {
                continue;
            }
            $rot = (int) $m[1];
            $rest = trim($m[2]);
            $parsed = $this->parseSide($rest);
            if ($parsed === null) {
                continue;
            }
            $sides[] = array_merge($parsed, ['rot' => $rot]);
        }

        $rows = [];
        $gameIndex = 0;
        for ($i = 0; $i + 1 < count($sides); $i += 2) {
            $a = $sides[$i];
            $b = $sides[$i + 1];
            // DonBest: odd rot visitor, even home
            $visitor = ((int) $a['rot'] % 2 === 1) ? $a : $b;
            $home = ((int) $a['rot'] % 2 === 1) ? $b : $a;
            $gameIndex++;
            $siteH = 'H'.$gameIndex;
            $siteA = 'A'.$gameIndex;

            $homeName = $this->normalizeName((string) $home['team']);
            $awayName = $this->normalizeName((string) $visitor['team']);

            $homeConf = ScheduleRowHelper::resolveConf('', $homeName, $teams);
            $awayConf = ScheduleRowHelper::resolveConf('', $awayName, $teams);

            $ou = $home['ou'] ?? $visitor['ou'] ?? null;
            if ($ou === null) {
                $ou = $home['ou_open'] ?? $visitor['ou_open'] ?? null;
            }

            $rows[] = $this->subjectRow(
                $homeName,
                $awayName,
                $date,
                $siteH,
                $home['spread'] ?? null,
                $ou,
                $home['score'] ?? null,
                $visitor['score'] ?? null,
                $homeConf,
                $awayConf,
                $teams,
                (int) $home['rot']
            );
            $rows[] = $this->subjectRow(
                $awayName,
                $homeName,
                $date,
                $siteA,
                $visitor['spread'] ?? ($home['spread'] !== null ? -1 * (float) $home['spread'] : null),
                $ou,
                $visitor['score'] ?? null,
                $home['score'] ?? null,
                $awayConf,
                $homeConf,
                $teams,
                (int) $visitor['rot']
            );
        }

        return $rows;
    }

    public function looksLike(string $text): bool
    {
        $plain = $this->stripRtf($text);
        if (preg_match('/^\s*MSG\b/im', $plain) || preg_match('/^\s*CBB\b/im', $plain)) {
            return true;
        }

        return (bool) preg_match('/^\d{3}\s+\S+/m', $plain);
    }

    /**
     * @param  array<string, string>  $teams
     * @return array<string, mixed>
     */
    private function subjectRow(
        string $team,
        string $foe,
        string $date,
        string $site,
        ?float $line,
        ?float $ou,
        ?int $tScore,
        ?int $fScore,
        string $tConf,
        string $fConf,
        array $teams,
        int $rot
    ): array {
        // Z-prefix foe when foe not on edit list / blank conf and team has conf
        $foeOut = $foe;
        $foeBase = preg_replace('/^Z+/i', '', $foe) ?? $foe;
        $foeBase = strtoupper(trim($foeBase));
        if (! isset($teams[$foeBase]) && ! str_starts_with($foe, 'Z')) {
            $foeOut = 'Z'.$foe;
            if ($fConf === '') {
                $fConf = '';
            }
        }

        return [
            'team' => $team,
            'foe' => $foeOut,
            'date' => $date,
            'site' => $site,
            'line' => $line,
            'ou_line' => $ou,
            't_score' => $tScore,
            'f_score' => $fScore,
            't_conf' => $tConf,
            'f_conf' => $fConf,
            'rvng' => 'Z0',
            'key' => ScheduleRowHelper::makeKey($team, $date),
            'source' => 'msg',
            'rot' => $rot,
        ];
    }

    /** @return array{team: string, ou_open: ?float, ou: ?float, spread: ?float, score: ?int}|null */
    private function parseSide(string $rest): ?array
    {
        // Team name then numeric tokens: Open Current MLine 1HSc FScore ...
        // Example: "Wofford              153.5   155     +1932            31     59"
        // Spread side: "Tennessee            -28     -24.5   -17000           34     90"
        if (! preg_match('/^(.+?)\s{2,}(.+)$/', $rest, $m)) {
            // single-space fallback: team then numbers
            if (! preg_match('/^([A-Za-z][A-Za-z0-9 .\'&\-]+?)\s+(-?\d)/', $rest, $m2)) {
                return null;
            }
            $team = trim($m2[1]);
            $numsPart = substr($rest, strlen($m2[1]));
        } else {
            $team = trim($m[1]);
            $numsPart = $m[2];
        }

        $tokens = preg_split('/\s+/', trim($numsPart)) ?: [];
        $nums = [];
        foreach ($tokens as $tok) {
            $tok = str_replace(',', '', $tok);
            if ($tok === '' || ! preg_match('/^[+-]?\d+(\.\d+)?$/', $tok)) {
                continue;
            }
            $nums[] = (float) $tok;
        }

        if ($team === '') {
            return null;
        }

        $ouOpen = null;
        $ou = null;
        $spread = null;
        $score = null;

        // Heuristic: totals are usually 120–250; spreads often |x| < 50; final scores 20–150 near end
        foreach ($nums as $n) {
            $abs = abs($n);
            if ($abs >= 100 && $abs <= 280) {
                if ($ouOpen === null) {
                    $ouOpen = $n;
                } elseif ($ou === null && $abs >= 100) {
                    $ou = $n;
                }
            } elseif ($abs < 80 && $spread === null && $abs > 0.1) {
                // first small number after totals often current spread for favorite/dog
                // but visitor total-open comes first — already classified as OU
            }
        }

        // Re-scan with position awareness from Diana layout:
        // Open(total or spread) Current(total or spread) MLine 1HSc FScore
        if (count($nums) >= 2) {
            $a = $nums[0];
            $b = $nums[1];
            if (abs($a) >= 100) {
                $ouOpen = $a;
                if (abs($b) >= 100) {
                    $ou = $b;
                } else {
                    $spread = $b;
                    $ou = $a;
                }
            } else {
                $spread = abs($b) < 80 ? $b : $a;
                if (abs($b) >= 100) {
                    $ou = $b;
                }
            }
        }

        // Current spread when Open was total and Current is spread: already handled
        // Prefer Current over Open for OU when both totals
        if ($ou === null && $ouOpen !== null) {
            $ou = $ouOpen;
        }

        // FScore = last integer in box-score range; skip OU totals (often repeated in ATS col)
        $ouRef = $ou ?? $ouOpen;
        for ($i = count($nums) - 1; $i >= 0; $i--) {
            $n = $nums[$i];
            if ($n != (int) $n) {
                continue;
            }
            $iv = (int) $n;
            if ($iv < 20 || $iv > 130) {
                continue;
            }
            if ($ouRef !== null && abs($iv - (float) $ouRef) < 0.01) {
                continue;
            }
            if ($ouOpen !== null && abs($iv - (float) $ouOpen) < 0.01) {
                continue;
            }
            $score = $iv;
            break;
        }

        // Spread: prefer Current when Open+Current are both spread-sized (|n|<50)
        $spreadCand = [];
        foreach (array_slice($nums, 0, 4) as $n) {
            if (abs($n) < 50 && abs($n) > 0.05) {
                if ($ou !== null && abs(abs($n) - abs($ou)) < 0.01) {
                    continue;
                }
                $spreadCand[] = $n;
            }
        }
        if (count($spreadCand) >= 2) {
            $spread = $spreadCand[1]; // Current
        } elseif (count($spreadCand) === 1) {
            $spread = $spreadCand[0];
        }

        return [
            'team' => $team,
            'ou_open' => $ouOpen,
            'ou' => $ou,
            'spread' => $spread,
            'score' => $score,
        ];
    }

    private function extractDate(string $text): string
    {
        if (preg_match('/\b(\d{1,2}\.\d{1,2}\.\d{2,4})\b/', $text, $m)) {
            return ScheduleRowHelper::normalizeDate($m[1]);
        }
        if (preg_match('/\b(\d{1,2}\/\d{1,2}\/\d{2,4})\b/', $text, $m)) {
            return ScheduleRowHelper::normalizeDate($m[1]);
        }

        return '';
    }

    private function stripRtf(string $text): string
    {
        if (! str_contains($text, '{\\rtf')) {
            return $text;
        }
        // Prefer plain text if shell textutil unavailable — crude strip
        $text = preg_replace('/\{\\\\rtf.*?\}/s', '', $text) ?? $text;
        $text = preg_replace('/\\\\[a-z]+\d* ?/i', '', $text) ?? $text;
        $text = str_replace(['{', '}'], '', $text);

        return html_entity_decode($text, ENT_QUOTES | ENT_HTML5);
    }

    private function normalizeName(string $name): string
    {
        $name = preg_replace('/\s+/', ' ', trim($name)) ?? '';

            return ScheduleRowHelper::listName(strtoupper($name));
        }
}
