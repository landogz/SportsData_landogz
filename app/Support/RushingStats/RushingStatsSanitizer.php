<?php

namespace App\Support\RushingStats;

/**
 * Guards the RushingStats JSON columns (cfb4s, nfl4s, nba4s, cbb4s) against
 * Blade source that was scraped into the database instead of a real value.
 *
 * A stored value such as
 *   {{ $rushingStats['year_record'] ?? '2025 Wins 10 • SEC • Rank #1' }}
 * is unwrapped to its fallback text; anything else that still looks like Blade
 * is dropped so the template's own fallback renders.
 */
class RushingStatsSanitizer
{
    public static function fromJson(?string $json): array
    {
        if ($json === null || trim($json) === '') {
            return [];
        }

        $decoded = json_decode($json, true);

        return is_array($decoded) ? self::sanitize($decoded) : [];
    }

    public static function sanitize(array $stats): array
    {
        foreach ($stats as $key => $value) {
            if (is_array($value)) {
                $stats[$key] = self::sanitize($value);
                continue;
            }

            if (!is_string($value) || !self::looksLikeBlade($value)) {
                continue;
            }

            $clean = self::unwrap($value);

            if ($clean === null) {
                unset($stats[$key]);
                continue;
            }

            $stats[$key] = $clean;
        }

        return $stats;
    }

    public static function looksLikeBlade(?string $value): bool
    {
        return is_string($value)
            && (str_contains($value, '{{') || str_contains($value, '{!!'));
    }

    /**
     * Pull the `?? 'fallback'` literal out of a Blade echo, or null when the
     * expression carries no usable text.
     */
    public static function unwrap(string $value): ?string
    {
        if (preg_match('/\?\?\s*([\'"])(.*?)\1\s*(?:\}\}|!!\})/s', $value, $match)) {
            $text = trim($match[2]);

            return $text === '' ? null : $text;
        }

        return null;
    }
}
