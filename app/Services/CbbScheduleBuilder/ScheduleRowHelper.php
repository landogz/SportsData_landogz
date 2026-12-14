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
            return $team;
        }

        return $team.$ymd;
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
        $key = (string) ($row['key'] ?? '');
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
