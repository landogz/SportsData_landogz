<?php

namespace App\Services\CbbScheduleBuilder;

use Carbon\Carbon;

class ScheduleRowHelper
{
    public static function normalizeDate(string $raw): string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return '';
        }

        // MSG style MM.DD.YY
        if (preg_match('/^(\d{1,2})\.(\d{1,2})\.(\d{2,4})$/', $raw, $m)) {
            $yy = strlen($m[3]) === 4 ? substr($m[3], -2) : str_pad($m[3], 2, '0', STR_PAD_LEFT);

            return sprintf('%02d/%02d/%s', (int) $m[1], (int) $m[2], $yy);
        }

        foreach (['m/d/Y', 'm/d/y', 'Y-m-d', 'Ymd'] as $fmt) {
            try {
                return Carbon::createFromFormat($fmt, $raw)->format('m/d/y');
            } catch (\Throwable) {
                // try next
            }
        }

        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{2,4})$/', $raw, $m)) {
            $yy = strlen($m[3]) === 4 ? substr($m[3], -2) : $m[3];

            return sprintf('%02d/%02d/%s', (int) $m[1], (int) $m[2], $yy);
        }

        return $raw;
    }

    public static function dateToYmd(string $dateMdY): string
    {
        try {
            return Carbon::createFromFormat('m/d/y', $dateMdY)->format('Ymd');
        } catch (\Throwable) {
            try {
                return Carbon::parse($dateMdY)->format('Ymd');
            } catch (\Throwable) {
                return '';
            }
        }
    }

    public static function makeKey(string $team, string $dateMdY): string
    {
        $ymd = self::dateToYmd($dateMdY);
        if ($ymd === '') {
            return self::cleanKey($team);
        }

        return self::cleanKey($team.$ymd);
    }

    /** @return array<string, string> UPPER team name => 4D CB_Teams.txt spelling */
    public static function listNames(): array
    {
        static $names = null;
        if ($names !== null) {
            return $names;
        }
        $path = (string) config('cbb_schedule_builder.teams_path', '');
        if ($path === '' || ! is_file($path)) {
            $path = resource_path('cbb-schedule-builder/CB_Teams.txt');
        }
        $names = [];
        if (! is_file($path)) {
            return $names;
        }
        foreach (file($path, FILE_IGNORE_NEW_LINES) ?: [] as $i => $line) {
            $parts = explode("\t", trim($line));
            $name = trim((string) ($parts[0] ?? ''));
            if ($name === '' || ($i === 0 && strtoupper($name) === 'TEAM')) {
                continue;
            }
            $names[strtoupper($name)] = $name;
        }

        return $names;
    }

    /** 4D list spelling for a team name, or the name unchanged. */
    public static function listName(string $name): string
    {
        return self::listNames()[strtoupper($name)] ?? $name;
    }

    /** Marc's Logs Lite Key has no spaces; Team / Foe keep theirs. */
    public static function cleanKey(string $key): string
    {
        return preg_replace('/\s+/u', '', $key) ?? str_replace([' ', "\t", "\n", "\r"], '', $key);
    }

    /**
     * Whole-name comparison key: STATE/SAINT = ST, NORTH/NORTHERN = N, etc.
     * Two names match only when the full names agree, never on a substring.
     */
    public static function teamMatchKey(string $name): string
    {
        $tokens = [
            'STATE' => 'ST', 'SAINT' => 'ST',
            'NORTH' => 'N', 'NORTHERN' => 'N',
            'SOUTH' => 'S', 'SOUTHERN' => 'S',
            'EAST' => 'E', 'EASTERN' => 'E',
            'WEST' => 'W', 'WESTERN' => 'W',
            'CENTRAL' => 'C',
        ];
        $parts = preg_split('/[^A-Z0-9]+/', strtoupper($name)) ?: [];
        $out = '';
        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }
            $out .= $tokens[$part] ?? $part;
        }

        return $out;
    }

    /**
     * @param  array<string, string>  $teams
     */
    public static function resolveConf(string $raw, string $team, array $teams): string
    {
        $raw = strtoupper(trim($raw));
        if ($raw !== '' && ! in_array($raw, ['???', 'ZZZ', 'CONFERENCE'], true)) {
            return $raw;
        }
        $base = preg_replace('/^Z+/i', '', $team) ?? $team;
        $base = strtoupper(trim($base));

        return (string) ($teams[$base] ?? '');
    }

    public static function nullableFloat(mixed $v): ?float
    {
        if ($v === null || $v === '') {
            return null;
        }
        if (! is_numeric($v)) {
            return null;
        }
        $f = (float) $v;

        return abs($f) < 0.00001 ? 0.0 : $f;
    }

    public static function nullableInt(mixed $v): ?int
    {
        if ($v === null || $v === '') {
            return null;
        }
        if (! is_numeric($v)) {
            return null;
        }

        return (int) round((float) $v);
    }

    public static function isBlankOrZero(?float $v): bool
    {
        return $v === null || abs($v) < 0.00001;
    }

    public static function isBlankOrZeroInt(?int $v): bool
    {
        return $v === null || $v === 0;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    public static function toExportRow(array $row): array
    {
        $date = (string) ($row['date'] ?? '');
        $team = (string) ($row['team'] ?? '');
        $key = self::cleanKey((string) ($row['key'] ?? ''));
        if ($key === '' && $team !== '' && $date !== '') {
            $key = self::makeKey($team, $date);
        }

        return [
            'Team' => $team,
            'Foe' => (string) ($row['foe'] ?? ''),
            'Date' => $date,
            'Site' => (string) ($row['site'] ?? ''),
            'Line' => self::fmtNum($row['line'] ?? null),
            'OULine' => self::fmtNum($row['ou_line'] ?? null),
            'TScore' => self::fmtInt($row['t_score'] ?? null),
            'FScore' => self::fmtInt($row['f_score'] ?? null),
            'TConf' => (string) ($row['t_conf'] ?? ''),
            'FConf' => (string) ($row['f_conf'] ?? ''),
            'RVNG' => (string) ($row['rvng'] ?? 'Z0'),
            'Key' => $key,
            'source' => (string) ($row['source'] ?? ''),
        ];
    }

    private static function fmtNum(mixed $v): string
    {
        if ($v === null || $v === '') {
            return '';
        }
        if (! is_numeric($v)) {
            return '';
        }
        $f = (float) $v;
        if (abs($f - round($f)) < 0.00001) {
            return (string) (int) round($f);
        }

        return rtrim(rtrim(number_format($f, 2, '.', ''), '0'), '.');
    }

    private static function fmtInt(mixed $v): string
    {
        if ($v === null || $v === '') {
            return '';
        }
        if (! is_numeric($v)) {
            return '';
        }

        return (string) (int) round((float) $v);
    }
}
