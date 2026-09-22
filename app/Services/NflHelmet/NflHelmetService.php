<?php

namespace App\Services\NflHelmet;

use App\Repositories\NflHelmet\NflHelmetRepository;

class NflHelmetService
{
    public function __construct(
        protected NflHelmetRepository $repository
    ) {
    }

    /**
     * Resolve NFL helmet path for an odds row (asset()-ready, no leading slash).
     * Prefers team_id map; falls back to name/abbr aliases.
     */
    public function pathForOddsTeam(?int $teamId, ?string $teamName = null, ?string $abbr = null): ?string
    {
        $filename = $this->repository->filenameForTeamId($teamId);
        if ($filename === null) {
            $filename = $this->repository->filenameFromNameOrAbbr($teamName, $abbr);
        }

        return $this->repository->pathForFilename($filename);
    }
}
