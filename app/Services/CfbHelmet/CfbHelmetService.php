<?php

namespace App\Services\CfbHelmet;

use App\Repositories\CfbHelmet\CfbHelmetRepository;

class CfbHelmetService
{
    public function __construct(
        protected CfbHelmetRepository $repository
    ) {
    }

    /**
     * Resolve CFB helmet path for an odds row (asset()-ready, no leading slash).
     * Prefers team_id via CfbTeamIdMap; falls back to name/abbr aliases.
     */
    public function pathForOddsTeam(?int $teamId, ?string $teamName = null, ?string $abbr = null): ?string
    {
        $key = $this->repository->keyForTeamId($teamId);
        if ($key === null) {
            $key = $this->repository->keyFromNameOrAbbr($teamName, $abbr);
        }

        if ($key === null) {
            return null;
        }

        return $this->repository->pathForKey($key);
    }
}
