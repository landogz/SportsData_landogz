<?php

namespace App\Services\Mlb2026Admin;

use App\Models\Mlb2026AdminGridEntry;
use App\Models\Mlb2026AdminIssue;
use App\Models\MlbQualifier;
use App\Models\MlbTeam;
use App\Repositories\Mlb2026Admin\Mlb2026AdminGridRepository;
use App\Services\Mlb2026\Mlb2026PnLBoard;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Mlb2026AdminGridService
{
    public const SECTIONS = [
        'good'            => 'The Good',
        'bad'             => 'The Bad',
        'pure'            => 'Pure Doves',
        'misc'            => 'Dirty White Balls',
        'congruence'      => 'Congruence',
        'clean'           => 'Clean Singles',
        'conflict'        => 'Conflict',
        'mainboard'       => 'Main Board',
        'matchup'         => 'Matchup',
        'qualifications'  => 'Qualifications',
    ];

    public const TABS = [
        'core'         => 'Core',
        'streaks'      => 'MRT Streaks',
        'division'     => 'Division View',
        'column_grid'  => 'Column Grid',
    ];

    public function __construct(
        protected Mlb2026AdminGridRepository $repository
    ) {}

    /**
     * @return array{
     *   view_date: string,
     *   daily: array{w:int,l:int,dollars:int},
     *   weekly: array{w:int,l:int,dollars:int},
     *   ytd: array{w:int,l:int,dollars:int},
     *   pnl: array{w:int,l:int,dollars:int,display:string}
     * }
     */
    public function panelForViewDate(string $viewDate): array
    {
        $pnl = Mlb2026PnLBoard::statsForViewDate($viewDate);
        $season = Mlb2026PnLBoard::seasonCategoryStats(2026);
        $scoreboard = DB::table('mlb2026_scoreboard')->where('season_year', 2026)->first();

        $ytd = [
            'w'       => (int) ($season['directional']['w'] ?? $scoreboard->season_w ?? 0),
            'l'       => (int) ($season['directional']['l'] ?? $scoreboard->season_l ?? 0),
            'dollars' => (int) ($season['directional']['dollars'] ?? 0),
        ];

        $pnlBlock = [
            'w'       => (int) ($season['directional']['w'] ?? 0),
            'l'       => (int) ($season['directional']['l'] ?? 0),
            'dollars' => (int) ($season['directional']['dollars'] ?? 0),
            'display' => Mlb2026PnLBoard::formatPnLDisplay($season['directional']),
        ];

        return [
            'view_date' => $viewDate,
            'daily'     => $pnl['daily'],
            'weekly'    => $pnl['weekly'],
            'ytd'       => $ytd,
            'pnl'       => $pnlBlock,
        ];
    }

    /**
     * @return array{entries: list<array>, issues: list<array>, teams: list<array>, sections: array, tabs: array, panel: array}
     */
    public function bundleForRange(string $from, string $to): array
    {
        $viewDate = $from === $to ? $from : $to;

        return [
            'from'     => $from,
            'to'       => $to,
            'panel'    => $this->panelForViewDate($viewDate),
            'entries'  => $this->mapEntries($this->repository->entriesBetween($from, $to)),
            'issues'   => $this->mapIssues($this->repository->issuesBetween($from, $to)),
            'teams'    => $this->teamOptions(),
            'sections' => self::SECTIONS,
            'tabs'     => self::TABS,
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function storeEntry(array $payload, ?int $userId): array
    {
        $entry = $this->repository->createEntry([
            'entry_date' => $payload['entry_date'],
            'team_id'    => strtoupper((string) $payload['team_id']),
            'section'    => (string) $payload['section'],
            'tab'        => (string) $payload['tab'],
            'core_wl'    => $payload['core_wl'] ?? null,
            'mrt_wl'     => $payload['mrt_wl'] ?? null,
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);

        return $this->mapEntry($entry);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function updateEntry(string $id, array $payload, ?int $userId): array
    {
        $entry = $this->repository->findEntry($id);
        if (! $entry) {
            throw new \RuntimeException('Grid entry not found.');
        }

        $entry = $this->repository->updateEntry($entry, [
            'entry_date' => $payload['entry_date'],
            'team_id'    => strtoupper((string) $payload['team_id']),
            'section'    => (string) $payload['section'],
            'tab'        => (string) $payload['tab'],
            'core_wl'    => $payload['core_wl'] ?? null,
            'mrt_wl'     => $payload['mrt_wl'] ?? null,
            'updated_by' => $userId,
        ]);

        return $this->mapEntry($entry);
    }

    public function deleteEntry(string $id): void
    {
        $entry = $this->repository->findEntry($id);
        if (! $entry) {
            throw new \RuntimeException('Grid entry not found.');
        }
        $this->repository->deleteEntry($entry);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function storeIssue(array $payload, ?int $userId): array
    {
        $issue = $this->repository->createIssue([
            'grid_entry_id'  => $payload['grid_entry_id'] ?? null,
            'issue_date'     => $payload['issue_date'],
            'team_id'        => strtoupper((string) $payload['team_id']),
            'section'        => (string) $payload['section'],
            'tab'            => (string) $payload['tab'],
            'core_wl'        => $payload['core_wl'] ?? null,
            'mrt_wl'         => $payload['mrt_wl'] ?? null,
            'description'    => $payload['description'] ?? null,
            'display_change' => (bool) ($payload['display_change'] ?? false),
            'created_by'     => $userId,
        ]);

        return $this->mapIssue($issue);
    }

    public function deleteIssue(string $id): void
    {
        $issue = $this->repository->findIssue($id);
        if (! $issue) {
            throw new \RuntimeException('Issue not found.');
        }
        $this->repository->deleteIssue($issue);
    }

    /**
     * Import settled qualifiers in range as grid rows (skip duplicates same date+team+section).
     */
    public function importFromQualifiers(string $from, string $to, ?int $userId): int
    {
        $existing = $this->repository->entriesBetween($from, $to)
            ->map(fn (Mlb2026AdminGridEntry $e) => $e->entry_date->format('Y-m-d') . '|' . $e->team_id . '|' . $e->section)
            ->flip();

        $qualifiers = MlbQualifier::with(['team', 'game'])
            ->whereBetween('game_date', [$from, $to])
            ->where('qualifies', true)
            ->where('recertify_flag', false)
            ->orderBy('game_date')
            ->get();

        $imported = 0;
        foreach ($qualifiers as $q) {
            $date = $q->game_date->format('Y-m-d');
            $team = strtoupper((string) $q->team_id);
            $section = (string) ($q->direction ?? 'misc');
            $key = $date . '|' . $team . '|' . $section;
            if ($existing->has($key)) {
                continue;
            }

            $this->repository->createEntry([
                'entry_date' => $date,
                'team_id'    => $team,
                'section'    => $section,
                'tab'        => 'core',
                'core_wl'    => $q->game_number_record,
                'mrt_wl'     => $q->mrt_dual_display ?? $q->series_mrt_record,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
            $existing->put($key, true);
            $imported++;
        }

        return $imported;
    }

    /**
     * @return list<array{id: string, abbr: string, name: string}>
     */
    private function teamOptions(): array
    {
        return MlbTeam::query()
            ->orderBy('name')
            ->get()
            ->map(fn (MlbTeam $t) => [
                'id'   => strtoupper((string) $t->team_id),
                'abbr' => strtoupper((string) $t->team_id),
                'name' => (string) $t->name,
            ])
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, Mlb2026AdminGridEntry>  $rows
     * @return list<array<string, mixed>>
     */
    private function mapEntries(Collection $rows): array
    {
        return $rows->map(fn (Mlb2026AdminGridEntry $e) => $this->mapEntry($e))->values()->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function mapEntry(Mlb2026AdminGridEntry $e): array
    {
        return [
            'id'         => $e->id,
            'entry_date' => $e->entry_date->format('Y-m-d'),
            'team_id'    => $e->team_id,
            'section'    => $e->section,
            'section_label' => self::SECTIONS[$e->section] ?? $e->section,
            'tab'        => $e->tab,
            'tab_label'  => self::TABS[$e->tab] ?? $e->tab,
            'core_wl'    => $e->core_wl,
            'mrt_wl'     => $e->mrt_wl,
            'updated_at' => $e->updated_at?->toIso8601String(),
        ];
    }

    /**
     * @param  Collection<int, Mlb2026AdminIssue>  $rows
     * @return list<array<string, mixed>>
     */
    private function mapIssues(Collection $rows): array
    {
        return $rows->map(fn (Mlb2026AdminIssue $i) => $this->mapIssue($i))->values()->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function mapIssue(Mlb2026AdminIssue $i): array
    {
        return [
            'id'              => $i->id,
            'grid_entry_id'   => $i->grid_entry_id,
            'issue_date'      => $i->issue_date->format('Y-m-d'),
            'team_id'         => $i->team_id,
            'section'         => $i->section,
            'section_label'   => self::SECTIONS[$i->section] ?? $i->section,
            'tab'             => $i->tab,
            'tab_label'       => self::TABS[$i->tab] ?? $i->tab,
            'core_wl'         => $i->core_wl,
            'mrt_wl'          => $i->mrt_wl,
            'description'     => $i->description,
            'display_change'  => (bool) $i->display_change,
            'created_at'      => $i->created_at?->toIso8601String(),
        ];
    }
}
