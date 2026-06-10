<?php

namespace App\Services\Mlb2026MoneyMovesOverride;

use App\Models\Mlb2026AdminGridEntry;
use App\Models\Mlb2026AdminIssue;
use App\Models\MlbTeam;
use App\Repositories\Mlb2026Admin\Mlb2026AdminGridRepository;
use App\Services\Mlb2026\MlbTeamAbbr;

/**
 * Applies admin grid field_overrides to Money Moves qualifications on /mlb2mins-test.
 * Only keys present in field_overrides replace engine values; other columns stay unchanged.
 */
class Mlb2026MoneyMovesOverrideService
{
    /** @var list<string> */
    public const MONEY_MOVES_SECTIONS = ['pure', 'good', 'bad', 'misc'];

    /** @var list<string> */
    public const OVERRIDE_KEYS = [
        'dayWeek',
        'siteDy',
        'gameNum',
        'serMRT',
        'serSite',
        'goodLabel',
        'goodVal',
    ];

    public function __construct(
        protected Mlb2026AdminGridRepository $repository
    ) {}

    /**
     * @param  array{pure: list<array>, good: list<array>, bad: list<array>, misc: list<array>}  $qualifications
     * @return array{pure: list<array>, good: list<array>, bad: list<array>, misc: list<array>}
     */
    public function apply(array $qualifications, string $viewDate): array
    {
        $entries = $this->repository->entriesForDate($viewDate)
            ->filter(fn (Mlb2026AdminGridEntry $e) => $e->tab === 'core');

        $issues = $this->repository->issuesForDate($viewDate)
            ->filter(fn (Mlb2026AdminIssue $i) => $i->tab === 'core');

        foreach (self::MONEY_MOVES_SECTIONS as $section) {
            $sectionEntries = $entries->where('section', $section)->values();
            $sectionIssues = $issues->where('section', $section)->values();

            $qualifications[$section] = $this->applySection(
                $qualifications[$section] ?? [],
                $sectionEntries,
                $sectionIssues
            );
        }

        return $qualifications;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  \Illuminate\Support\Collection<int, Mlb2026AdminGridEntry>  $entries
     * @param  \Illuminate\Support\Collection<int, Mlb2026AdminIssue>  $issues
     * @return list<array<string, mixed>>
     */
    private function applySection(array $rows, $entries, $issues): array
    {
        $hiddenTeams = $this->hiddenTeamsForSection($entries, $issues);
        $engineTeams = array_map(
            fn (array $row) => $this->canonicalTeamId((string) ($row['team'] ?? '')),
            $rows
        );

        if ($hiddenTeams !== [] && $rows !== []) {
            $rows = array_values(array_filter(
                $rows,
                fn (array $row) => ! in_array($this->canonicalTeamId((string) ($row['team'] ?? '')), $hiddenTeams, true)
            ));
        }

        if ($entries->isEmpty()) {
            return $rows;
        }

        $byTeam = [];
        foreach ($entries as $entry) {
            if ($entry->hidden) {
                continue;
            }
            $byTeam[$this->canonicalTeamId($entry->team_id)] = $entry;
        }

        foreach ($rows as &$row) {
            $team = $this->canonicalTeamId((string) ($row['team'] ?? ''));
            if (! isset($byTeam[$team])) {
                continue;
            }
            $row = $this->mergeOverrides($row, $byTeam[$team]);
            unset($byTeam[$team]);
        }
        unset($row);

        foreach ($byTeam as $team => $entry) {
            if (in_array($team, $hiddenTeams, true)) {
                continue;
            }
            if (in_array($team, $engineTeams, true)) {
                continue;
            }
            $rows[] = $this->buildSyntheticRow($entry);
        }

        return $rows;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function mergeOverrides(array $row, Mlb2026AdminGridEntry $entry): array
    {
        $overrides = $this->resolveOverrides($entry);

        foreach ($overrides as $key => $value) {
            if (in_array($key, self::OVERRIDE_KEYS, true)) {
                $row[$key] = $value;
            }
        }

        if (! empty($overrides['goodLabel']) || array_key_exists('goodVal', $overrides)) {
            $row['goodOverride'] = true;
        }

        $row['adminOverride'] = true;

        return $row;
    }

    /**
     * @return array<string, string>
     */
    private function resolveOverrides(Mlb2026AdminGridEntry $entry): array
    {
        $overrides = is_array($entry->field_overrides) ? $entry->field_overrides : [];

        if ($overrides === [] && ($entry->core_wl || $entry->mrt_wl)) {
            if ($entry->core_wl) {
                $overrides['gameNum'] = (string) $entry->core_wl;
            }
            if ($entry->mrt_wl) {
                $mrt = explode('|', (string) $entry->mrt_wl)[0];
                $overrides['serMRT'] = trim($mrt);
            }
        }

        return array_filter(
            $overrides,
            static fn ($v) => $v !== null && $v !== ''
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function buildSyntheticRow(Mlb2026AdminGridEntry $entry): array
    {
        $team = MlbTeam::query()->where('team_id', $entry->team_id)->first();
        $abbr = MlbTeamAbbr::canonical($team?->abbreviation ?? $entry->team_id, $team?->name);

        $row = [
            'team' => $abbr,
            'ml' => 0,
            'foe' => '—',
            'foeMl' => null,
            'dayWk' => '0-0',
            'siteDy' => '0-0',
            'gameNum' => '0-0',
            'serMRT' => '0-0',
            'serMRTb' => '0-0',
            'serSite' => '0-0',
            'conv' => 0,
            'sortGood' => 0,
            'sortBad' => 0,
            'gameDesc' => '—',
            'direction' => $entry->section,
            'lane' => $entry->section,
            'recertify' => false,
            'adminOverride' => true,
            'adminSynthetic' => true,
        ];

        return $this->mergeOverrides($row, $entry);
    }

    private function canonicalTeamId(string $teamId): string
    {
        return MlbTeamAbbr::canonical($teamId);
    }

    /**
     * Display = N on an issue log row suppresses that team on Money Moves for that section/date.
     *
     * @param  \Illuminate\Support\Collection<int, Mlb2026AdminGridEntry>  $entries
     * @param  \Illuminate\Support\Collection<int, Mlb2026AdminIssue>  $issues
     * @return list<string>
     */
    private function hiddenTeamsForSection($entries, $issues): array
    {
        $hidden = [];

        foreach ($entries as $entry) {
            if ($entry->hidden) {
                $hidden[] = $this->canonicalTeamId($entry->team_id);
            }
        }

        $latestIssueByTeam = [];
        foreach ($issues as $issue) {
            $team = $this->canonicalTeamId($issue->team_id);
            if (! isset($latestIssueByTeam[$team])) {
                $latestIssueByTeam[$team] = $issue;
            }
        }
        foreach ($latestIssueByTeam as $team => $issue) {
            if (! $issue->display_change) {
                $hidden[] = $team;
            }
        }

        return array_values(array_unique($hidden));
    }
}
