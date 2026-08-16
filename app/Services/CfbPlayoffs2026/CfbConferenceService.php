<?php

namespace App\Services\CfbPlayoffs2026;

use App\Repositories\CfbPlayoffs2026\CfbConferenceRepository;

class CfbConferenceService
{
    public function __construct(
        protected CfbConferenceRepository $repository
    ) {
    }

    public function catalog(): array
    {
        $teamsByConference = $this->repository->teamsByConference();
        $playoffTeams = $this->repository->playoffTeams();

        $conferences = array_map(function (array $conference) use ($teamsByConference, $playoffTeams) {
            $id = $conference['id'];
            $teams = $id === 'playoff'
                ? $playoffTeams
                : ($teamsByConference[$id] ?? []);

            $conference['team_count'] = count($teams);
            $conference['teams'] = $teams;
            $conference['ready'] = count($teams) > 0;

            return $conference;
        }, $this->repository->all());

        return [
            'default' => 'playoff',
            'year' => 2026,
            'access' => [
                'su' => 'free',
                'ats' => 'paid',
                'ou' => 'paid',
            ],
            'conferences' => $conferences,
        ];
    }
}
