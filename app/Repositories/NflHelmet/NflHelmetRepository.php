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
        $name = strtolower(trim((string) $teamName));
        if ($name !== '') {
            $aliases = config('nfl_helmets.name_aliases', []);
            if (isset($aliases[$name]) && is_string($aliases[$name])) {
                return $aliases[$name];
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

        $full = public_path(self::DIR . '/' . $filename);
        if (! is_file($full)) {
            return null;
        }

        return self::DIR . '/' . $filename;
    }
}
