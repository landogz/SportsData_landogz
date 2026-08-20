<?php

namespace App\Services\CfbPlayoffs2026;

use App\Repositories\CfbPlayoffs2026\CfbConferenceRepository;
use Throwable;

class CfbConferenceService
{
    public function __construct(
        protected CfbConferenceRepository $repository,
        protected CfbTop24Service $top24
    ) {
    }

    public function bannerConference(?string $id): array
    {
        $conference = $id ? $this->repository->find($id) : $this->repository->find('playoff');
        if (!$conference) {
            $conference = $this->repository->find('playoff') ?? [
                'id' => 'playoff',
                'code' => 'PLAYOFF',
                'label' => 'CFB Playoff · Top 24',
                'short' => 'TOP 24',
                'logo' => '/img/cfb-playoffs-2026/conferences/playoff.png',
                'banner_logo' => '/img/cfb-playoffs-2026/sportsdata-orange.png',
                'is_playoff' => true,
            ];
        }

        $conference['banner_logo'] = $conference['banner_logo']
            ?? (!empty($conference['is_playoff'])
                ? '/img/cfb-playoffs-2026/sportsdata-orange.png'
                : ($conference['logo'] ?? '/img/cfb-playoffs-2026/sportsdata-orange.png'));

        return $conference;
    }

    public function catalog(): array
    {
        $teamsByConference = $this->repository->teamsByConference();
        $playoffTeams = $this->activePlayoffTeams();

        $conferences = array_map(function (array $conference) use ($teamsByConference, $playoffTeams) {
            $id = $conference['id'];
            $teams = $id === 'playoff'
                ? $playoffTeams
                : ($teamsByConference[$id] ?? []);

            $conference['team_count'] = count($teams);
            $conference['teams'] = $teams;
            $conference['ready'] = count($teams) > 0;
            $conference['banner_logo'] = $conference['banner_logo']
                ?? (!empty($conference['is_playoff'])
                    ? '/img/cfb-playoffs-2026/sportsdata-orange.png'
                    : ($conference['logo'] ?? ''));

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

    /**
     * @return array<int, string>
     */
    protected function activePlayoffTeams(): array
    {
        try {
            $keys = $this->top24->publicTeamKeys();
            if ($keys !== []) {
                return $keys;
            }
        } catch (Throwable $e) {
            // fall through to seeded list
        }

        return $this->repository->playoffTeams();
    }
}
