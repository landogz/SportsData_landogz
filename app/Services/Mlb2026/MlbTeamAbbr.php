<?php

namespace App\Services\Mlb2026;

/**
 * Canonical MLB team abbreviations for Matrix UI keys (30-team board).
 */
class MlbTeamAbbr
{
    public static function canonical(?string $abbr, ?string $fallbackName = null): string
    {
        $value = strtoupper(trim((string) $abbr));
        if ($value === '' && $fallbackName) {
            $value = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $fallbackName), 0, 3));
        }

        return match ($value) {
            'TBR', 'TAM' => 'TB',
            'KCR', 'KAN' => 'KC',
            'SDP' => 'SD',
            'SFG' => 'SF',
            'WSN' => 'WSH',
            'ATH' => 'OAK',
            default => $value,
        };
    }
}
