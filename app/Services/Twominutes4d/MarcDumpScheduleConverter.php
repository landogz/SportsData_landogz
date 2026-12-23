<?php

namespace App\Services\Twominutes4d;

use Carbon\Carbon;
use Illuminate\Support\Str;

/**
 * Convert Marc schedule dumps (CB-NEW / NBA-NEW family) or Claude bare-bones
 * TSVs into twominutes_4d import row attrs — no Rot invented.
 */
class MarcDumpScheduleConverter
{
    /**
     * @return list<array<string, mixed>>
     */
    public function convertRaw(string $raw, string $sport, Twominutes4dWeekCalendar $weeks): array
    {
        $text = $this->normalizeText($raw);
        $lines = preg_split("/\n/", $text) ?: [];
        $lines = array_values(array_filter($lines, fn ($l) => trim((string) $l) !== ''));
        if ($lines === []) {
            return [];
        }

        $delimiter = $this->detectDelimiter($lines[0]);
        $first = $this->splitLine($lines[0], $delimiter);

        if ($this->isClaudeHeader($first)) {
            array_shift($lines);

            return $this->rowsFromClaudeLines($lines, $delimiter, $sport, $weeks);
        }

        if ($this->isMarcDumpRow($first) || $this->looksLikeMarcDumpFile($lines, $delimiter)) {
            $teams = $this->loadEditTeams();

            return $this->rowsFromMarcDump($lines, $delimiter, $sport, $weeks, $teams);
        }

        return [];
    }

    public function looksLikeScheduleDump(string $raw): bool
    {
        $text = $this->normalizeText($raw);
        $lines = preg_split("/\n/", $text) ?: [];
        $lines = array_values(array_filter($lines, fn ($l) => trim((string) $l) !== ''));
        if ($lines === []) {
            return false;
        }

        $delimiter = $this->detectDelimiter($lines[0]);
        $first = $this->splitLine($lines[0], $delimiter);

        // Real 2 Mins exports always include Rot in the header row.
        if ($this->headerHasRot($first)) {
            return false;
        }

        return $this->isClaudeHeader($first)
            || $this->isMarcDumpRow($first)
            || $this->looksLikeMarcDumpFile($lines, $delimiter);
    }

    private function normalizeText(string $raw): string
    {
        if (str_starts_with($raw, "\xEF\xBB\xBF")) {
            $raw = substr($raw, 3);
        }

        return str_replace(["\r\n", "\r"], "\n", $raw);
    }

    private function detectDelimiter(string $line): string
    {
        return substr_count($line, "\t") >= 3 ? "\t" : ',';
    }

    /**
     * @return list<string>
     */
    private function splitLine(string $line, string $delimiter): array
    {
        return array_map(
            fn ($h) => trim((string) $h),
            str_getcsv($line, $delimiter)
        );
    }

    /**
     * @param  list<string>  $cols
     */
    private function headerHasRot(array $cols): bool
    {
        foreach ($cols as $c) {
            if (strcasecmp(preg_replace('/\s+/', '', $c) ?? '', 'Rot') === 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<string>  $cols
     */
    private function isClaudeHeader(array $cols): bool
    {
        $norm = array_map(
            fn ($c) => strtoupper(preg_replace('/\s+/', '', $c) ?? ''),
            $cols
        );

        return ($norm[0] ?? '') === 'TEAM'
            && ($norm[1] ?? '') === 'FOE'
            && ($norm[2] ?? '') === 'DATE'
            && ($norm[3] ?? '') === 'SITE';
    }

    /**
     * @param  list<string>  $cols
     */
    private function isMarcDumpRow(array $cols): bool
    {
        if (count($cols) < 5) {
            return false;
        }
        $c0 = strtoupper($cols[0]);
        if ($c0 === '' || $c0 === 'TEAM' || $c0 === 'ROT') {
            return false;
        }
        if (! preg_match('/^\d{1,2}\/\d{1,2}\/\d{2,4}$/', $cols[2])) {
            return false;
        }
        $site = strtoupper($cols[4]);

        return (bool) preg_match('/^(H|A)\d+$|^N$/', $site);
    }

    /**
     * Fallback: majority of first data lines look like Marc dump rows.
     *
     * @param  list<string>  $lines
     */
    private function looksLikeMarcDumpFile(array $lines, string $delimiter): bool
    {
        $check = array_slice($lines, 0, min(8, count($lines)));
        $hits = 0;
        foreach ($check as $line) {
            if ($this->isMarcDumpRow($this->splitLine($line, $delimiter))) {
                $hits++;
            }
        }

        return $hits >= 2;
    }

    /**
     * @param  list<string>  $lines
     * @param  array<string, string>  $teams
     * @return list<array<string, mixed>>
     */
    private function rowsFromMarcDump(
        array $lines,
        string $delimiter,
        string $sport,
        Twominutes4dWeekCalendar $weeks,
        array $teams
    ): array {
        $out = [];
        foreach ($lines as $line) {
            $cols = $this->splitLine($line, $delimiter);
            if (count($cols) < 5) {
                continue;
            }
            $team = $this->normalizeName($cols[0]);
            $foe = $this->normalizeName($cols[1]);
            if ($team === '' || $foe === '' || $this->isZ($team)) {
                continue;
            }
            if ($teams !== [] && ! isset($teams[$team])) {
                continue;
            }

            $date = $this->parseDate($cols[2]);
            $site = trim((string) $cols[4]);
            $lineVal = trim((string) ($cols[3] ?? ''));
            $tconf = $this->resolveConf(trim((string) ($cols[9] ?? '')), $team, $teams);
            $fconf = $this->resolveConf(trim((string) ($cols[10] ?? '')), $foe, $teams);

            $out[] = $this->shellRow($sport, $weeks, $team, $foe, $date, $site, $lineVal, $tconf, $fconf);
        }

        return $out;
    }

    /**
     * @param  list<string>  $lines
     * @return list<array<string, mixed>>
     */
    private function rowsFromClaudeLines(
        array $lines,
        string $delimiter,
        string $sport,
        Twominutes4dWeekCalendar $weeks
    ): array {
        $out = [];
        foreach ($lines as $line) {
            $cols = $this->splitLine($line, $delimiter);
            if (count($cols) < 4) {
                continue;
            }
            $team = $this->normalizeName($cols[0]);
            $foe = $this->normalizeName($cols[1]);
            if ($team === '' || $this->isZ($team)) {
                continue;
            }
            $date = $this->parseDate($cols[2]);
            $site = trim((string) $cols[3]);
            $tconf = trim((string) ($cols[4] ?? ''));
            $fconf = trim((string) ($cols[5] ?? ''));

            $out[] = $this->shellRow($sport, $weeks, $team, $foe, $date, $site, null, $tconf, $fconf);
        }

        return $out;
    }

    /**
     * @return array<string, mixed>
     */
    private function shellRow(
        string $sport,
        Twominutes4dWeekCalendar $weeks,
        string $team,
        string $foe,
        ?string $gameDate,
        string $site,
        ?string $line,
        string $tconf,
        string $fconf
    ): array {
        return [
            'uuid' => (string) Str::uuid(),
            'rot' => null,
            'tc' => 'Schedule',
            'game_date' => $gameDate,
            'sport_week' => $weeks->weekIndex($sport, $gameDate),
            'team' => $team,
            'mrt' => $foe !== '' ? $foe : null,
            'streak' => null,
            'streak_wins' => null,
            'streak_losses' => null,
            'qualify_bucket' => null,
            'is_national_tv' => 0,
            'is_top24' => 0,
            'loss_1' => null,
            'loss_2' => null,
            'loss_3' => null,
            'type' => 'Schedule',
            'role' => $site !== '' ? $site : null,
            'current_line' => ($line !== null && $line !== '') ? $line : null,
            'avg_line' => null,
            'avg_ld' => null,
            'this_year' => null,
            'overall' => null,
            'pct' => null,
            'string_full' => $foe !== '' ? "vs {$foe}" : null,
            'ty_string' => null,
            'criteria_num' => null,
            'criteria_code' => trim($tconf.($fconf !== '' ? '/'.$fconf : '')) ?: null,
        ];
    }

    private function isZ(string $name): bool
    {
        return str_starts_with(ltrim(strtoupper($name)), 'Z');
    }

    private function normalizeName(string $name): string
    {
        $name = trim(preg_replace('/\s+/', ' ', $name) ?? '');
        if ($name === '') {
            return '';
        }
        if (($name[0] === 'z' || $name[0] === 'Z') && isset($name[1]) && $name[1] !== ' ') {
            return 'Z'.strtoupper(substr($name, 1));
        }

        return strtoupper($name);
    }

    private function parseDate(string $raw): ?string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        foreach (['m/d/Y', 'm/d/y', 'Y-m-d'] as $fmt) {
            try {
                return Carbon::createFromFormat($fmt, $raw)->format('Y-m-d');
            } catch (\Throwable) {
            }
        }
        try {
            return Carbon::parse($raw)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param  array<string, string>  $teams
     */
    private function resolveConf(string $raw, string $team, array $teams): string
    {
        $conf = strtoupper(trim($raw));
        if ($conf === '' || $conf === '???' || $conf === 'ZZZ') {
            if ($this->isZ($team)) {
                return '';
            }

            return $teams[$this->normalizeName($team)] ?? '';
        }

        return $conf;
    }

    /**
     * @return array<string, string>
     */
    private function loadEditTeams(): array
    {
        $path = (string) config('cbb_schedule_builder.teams_path', resource_path('cbb-schedule-builder/CB_Teams.txt'));
        if (! is_readable($path)) {
            return [];
        }
        $out = [];
        foreach (file($path, FILE_IGNORE_NEW_LINES) ?: [] as $i => $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = explode("\t", $line);
            $name = strtoupper(trim($parts[0]));
            if ($i === 0 && $name === 'TEAM') {
                continue;
            }
            if ($name === '' || $this->isZ($name)) {
                continue;
            }
            $conf = strtoupper(trim($parts[1] ?? ''));
            if ($conf === '???' || $conf === 'CONFERENCE') {
                $conf = '';
            }
            $out[$name] = $conf;
        }

        return $out;
    }
}
