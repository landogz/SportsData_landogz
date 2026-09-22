<?php

namespace App\Repositories\CfbHelmet;

use App\Repositories\CfbPlayoffs2026\CfbConferenceRepository;
use App\Repositories\CfbPlayoffs2026\CfbTeamIdMap;

class CfbHelmetRepository
{
    public function __construct(
        protected CfbConferenceRepository $conferenceRepository
    ) {
    }

    /**
     * Invert CfbTeamIdMap: teams.team_id → catalog key.
     *
     * @return array<int, string>
     */
    public function keyByTeamId(): array
    {
        static $inverted = null;
        if ($inverted !== null) {
            return $inverted;
        }

        $inverted = [];
        foreach (CfbTeamIdMap::all() as $key => $teamId) {
            $inverted[(int) $teamId] = $key;
        }

        return $inverted;
    }

    public function keyForTeamId(?int $teamId): ?string
    {
        if ($teamId === null || $teamId <= 0) {
            return null;
        }

        return $this->keyByTeamId()[$teamId] ?? null;
    }

    public function keyFromNameOrAbbr(?string $teamName, ?string $abbr = null): ?string
    {
        $name = strtolower(trim((string) $teamName));
        if ($name !== '') {
            $aliases = config('cfb_helmets.name_aliases', []);
            if (isset($aliases[$name]) && is_string($aliases[$name])) {
                return $aliases[$name];
            }

            foreach ($this->conferenceRepository->teamCatalog() as $team) {
                if (strcasecmp($team['label'] ?? '', (string) $teamName) === 0) {
                    return $team['key'];
                }
            }

            $tryKey = strtoupper(preg_replace('/\s+/', '-', trim((string) $teamName)) ?? '');
            $tryKey = str_replace(['STATE', 'ST.'], ['ST', 'ST'], $tryKey);
            if ($tryKey !== '' && ! str_contains($this->conferenceRepository->helmetUrl($tryKey), '_blank-shell')) {
                return $tryKey;
            }
        }

        $abbrKey = strtoupper(trim((string) $abbr));
        if ($abbrKey !== '') {
            $abbrAliases = config('cfb_helmets.abbr_aliases', []);
            if (isset($abbrAliases[$abbrKey]) && is_string($abbrAliases[$abbrKey])) {
                return $abbrAliases[$abbrKey];
            }
        }

        return null;
    }

    /**
     * Public-relative path suitable for asset(), or null if no real helmet file.
     */
    public function pathForKey(string $key): ?string
    {
        $url = $this->conferenceRepository->helmetUrl($key);
        if ($url === '' || str_contains($url, '_blank-shell')) {
            return null;
        }

        return ltrim($url, '/');
    }
}
