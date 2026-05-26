<?php

namespace App\Services;

use App\Repositories\WnbaTeamRepository;
use Illuminate\Support\Collection;

class WnbaTeamService
{
    public function __construct(
        protected WnbaTeamRepository $repository
    ) {
    }

    /**
     * Current WNBA franchises for admin dropdowns (mapped to wnba4core team keys).
     *
     * @return array<int, array{key: string, label: string, abbr: string, team_id: int|null, db_team_id: int|null}>
     */
    public function franchisesForDropdown(): array
    {
        $configTeams = config('wnba4core.teams', []);
        $abbrev = config('wnba4core.abbrev', []);
        $dbTeams = $this->repository->forWnbaLeague();
        $franchises = [];

        foreach ($configTeams as $key => $label) {
            $match = $this->findBestMatch($dbTeams, (string) $label, $abbrev[$key] ?? null);
            $franchises[] = [
                'key' => $key,
                'label' => $match?->team_name ?? $label,
                'abbr' => $abbrev[$key] ?? ($match?->team_abbreviation ?? ''),
                'team_id' => $match?->id ?? null,
                'db_team_id' => $match?->team_id ?? null,
            ];
        }

        return $franchises;
    }

    /** @return array<int, string> */
    public function franchiseKeys(): array
    {
        return array_column($this->franchisesForDropdown(), 'key');
    }

    /** @return array<string, string> key => abbr */
    public function abbrevByKey(): array
    {
        $map = [];
        foreach ($this->franchisesForDropdown() as $team) {
            $map[$team['key']] = $team['abbr'];
        }

        return $map;
    }

    /**
     * Franchises for public 4 Core board (logos + conference).
     *
     * @return array<int, array{key: string, label: string, abbr: string, logo: ?string, team_id: int|null}>
     */
    public function franchisesForBoard(): array
    {
        $dbTeams = $this->repository->forWnbaLeague()->keyBy('id');
        $logoOverrides = config('wnba4core.team_logos', []);

        return array_map(function (array $team) use ($dbTeams, $logoOverrides) {
            $logo = null;
            $override = $logoOverrides[$team['key']] ?? null;
            if (! empty($override)) {
                $logo = asset($override);
            } else {
                $dbId = $team['team_id'] ?? null;
                if ($dbId && $dbTeams->has($dbId)) {
                    $path = $dbTeams->get($dbId)->logo ?? null;
                    if (! empty($path)) {
                        $logo = asset($path);
                    }
                }
            }

            return array_merge($team, ['logo' => $logo]);
        }, $this->franchisesForDropdown());
    }

    /**
     * Public img path for WNBA teams with configured overrides (e.g. Portland Fire, Toronto).
     */
    public function logoPathForTeamName(?string $teamName): ?string
    {
        $key = $this->keyFromTeamName(trim((string) $teamName));
        if ($key === null) {
            return null;
        }

        $path = config('wnba4core.team_logos.' . $key);

        return is_string($path) && $path !== '' ? $path : null;
    }

    public function keyFromTeamName(string $teamName): ?string
    {
        $teamName = trim($teamName);
        if ($teamName === '') {
            return null;
        }

        foreach (config('wnba4core.teams', []) as $key => $label) {
            if (strcasecmp($label, $teamName) === 0) {
                return $key;
            }
        }

        $lower = strtolower($teamName);
        foreach (config('wnba4core.teams', []) as $key => $label) {
            if (str_contains(strtolower($label), $lower) || str_contains($lower, strtolower($key))) {
                return $key;
            }
        }

        $aliases = [
            'dream' => 'Atlanta', 'sky' => 'Chicago', 'sun' => 'Connecticut', 'fever' => 'Indiana',
            'liberty' => 'NewYork', 'mystics' => 'Washington', 'tempo' => 'Toronto', 'wings' => 'Dallas',
            'valkyries' => 'GoldenState', 'aces' => 'LasVegas', 'sparks' => 'LosAngeles', 'lynx' => 'Minnesota',
            'mercury' => 'Phoenix', 'storm' => 'Seattle', 'fire' => 'Portland',
        ];
        foreach ($aliases as $needle => $key) {
            if (str_contains($lower, $needle)) {
                return $key;
            }
        }

        return null;
    }

    public function franchiseByKey(string $key): ?array
    {
        foreach ($this->franchisesForBoard() as $team) {
            if ($team['key'] === $key) {
                return $team;
            }
        }

        return null;
    }

    protected function findBestMatch(Collection $dbTeams, string $label, ?string $preferredAbbr): ?object
    {
        $candidates = $dbTeams->filter(function ($row) use ($label) {
            $name = (string) ($row->team_name ?? '');
            $full = (string) ($row->team_fullname ?? '');

            return strcasecmp($name, $label) === 0
                || strcasecmp($full, $label) === 0
                || str_contains(strtolower($name), strtolower($label))
                || str_contains(strtolower($label), strtolower($name));
        });

        if ($candidates->isEmpty()) {
            return null;
        }

        if ($preferredAbbr) {
            $byAbbr = $candidates->first(function ($row) use ($preferredAbbr) {
                return strcasecmp((string) ($row->team_abbreviation ?? ''), $preferredAbbr) === 0;
            });
            if ($byAbbr) {
                return $byAbbr;
            }
        }

        return $candidates->sortByDesc(fn ($row) => strlen((string) ($row->team_name ?? '')))->first();
    }
}
