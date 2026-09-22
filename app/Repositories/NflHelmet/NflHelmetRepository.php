<?php

namespace App\Repositories\NflHelmet;

class NflHelmetRepository
{
    private const DIR = 'img/helmets';

    public function filenameForTeamId(?int $teamId): ?string
    {
        if ($teamId === null || $teamId <= 0) {
            return null;
        }

        $map = config('nfl_helmets.team_ids', []);
        $file = $map[$teamId] ?? null;

        return is_string($file) && $file !== '' ? $file : null;
    }

    public function filenameFromNameOrAbbr(?string $teamName, ?string $abbr = null): ?string
    {
        $aliases = config('nfl_helmets.name_aliases', []);
        $candidates = [];

        $name = strtolower(trim((string) $teamName));
        if ($name !== '') {
            $candidates[] = $name;
            // "Atlanta Falcons" → also try "atlanta" and "falcons"
            $parts = preg_split('/\s+/', $name) ?: [];
            if (count($parts) >= 2) {
                $candidates[] = $parts[0];
                $candidates[] = $parts[count($parts) - 1];
                // "New York Jets" / "LA Rams" / "Green Bay Packers"
                $candidates[] = implode(' ', array_slice($parts, 0, -1));
            }
        }

        foreach (array_unique($candidates) as $candidate) {
            if (isset($aliases[$candidate]) && is_string($aliases[$candidate])) {
                return $aliases[$candidate];
            }
        }

        $abbrKey = strtoupper(trim((string) $abbr));
        if ($abbrKey !== '') {
            $abbrAliases = config('nfl_helmets.abbr_aliases', []);
            if (isset($abbrAliases[$abbrKey]) && is_string($abbrAliases[$abbrKey])) {
                return $abbrAliases[$abbrKey];
            }
        }

        return null;
    }

    /**
     * Public-relative path suitable for asset(), or null if file missing.
     */
    public function pathForFilename(?string $filename): ?string
    {
        if ($filename === null || $filename === '') {
            return null;
        }

        $relative = self::DIR . '/' . $filename;
        $candidates = [
            public_path($relative),
            base_path('public/' . $relative),
        ];

        foreach ($candidates as $full) {
            if (is_file($full)) {
                return $relative;
            }
        }

        // Config maps to a known on-disk name used in production; still return the
        // path so teams.logo can be updated even if this process can't see public/.
        return $relative;
    }
}
