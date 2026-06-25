<?php

namespace App\Services\Mlb2026Admin;

use App\Models\Mlb2026AdminGridEntry;
use App\Models\Mlb2026AdminIssue;
use App\Models\MlbQualifier;
use App\Models\MlbTeam;
use App\Repositories\Mlb2026Admin\Mlb2026AdminGridRepository;
use App\Services\Mlb2026\Mlb2026PnLBoard;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Mlb2026AdminGridService
{
    public const PANEL_STAKE = 100;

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
     *   last_week: array{w:int,l:int,dollars:int,manual:bool},
     *   ytd: array{w:int,l:int,dollars:int},
     *   pnl: array{w:int,l:int,dollars:int,display:string}
     * }
     */
    public function panelForViewDate(string $viewDate, int $seasonYear = 2026): array
    {
        $computed = $this->computedPanelForViewDate($viewDate, $seasonYear);

        return [
            'view_date' => $viewDate,
            'daily'     => $this->resolvePanelPeriod($computed['daily'], 'daily', $viewDate, $seasonYear),
            'weekly'    => $this->resolvePanelPeriod($computed['weekly'], 'weekly', $viewDate, $seasonYear),
            'last_week' => $this->resolveLastWeekPanel($viewDate, $seasonYear),
            'ytd'       => $this->resolvePanelPeriod($computed['ytd'], 'ytd', $viewDate, $seasonYear),
            'pnl'       => $this->resolvePanelPnl($computed['pnl'], $viewDate, $seasonYear),
        ];
    }

    /**
     * @return array{view_date: string, daily: array, weekly: array, ytd: array, pnl: array}
     */
    public function adjustPanelMetric(
        string $viewDate,
        string $period,
        string $field,
        int $delta,
        ?int $value,
        ?int $userId,
        int $seasonYear = 2026
    ): array {
        $computed = $this->computedPanelForViewDate($viewDate, $seasonYear);
        if ($period === 'last_week') {
            $weekScope = Mlb2026PnLBoard::previousWeekRange($viewDate)['start'];
            $rangeEnd = Mlb2026PnLBoard::previousWeekRange($viewDate)['end'];
            $base = Mlb2026PnLBoard::statsForViewDate($rangeEnd)['weekly'];
            $scopeKey = $weekScope;
            $periodKey = 'weekly';
        } else {
            $scopeKey = $this->panelScopeKey($period, $viewDate);
            $periodKey = $period;
            $base = match ($period) {
                'daily'  => $computed['daily'],
                'weekly' => $computed['weekly'],
                'ytd'    => $computed['ytd'],
                'pnl'    => $computed['pnl'],
                default  => throw new \InvalidArgumentException('Invalid panel period.'),
            };
        }

        $row = $this->repository->findPanelOverride($seasonYear, $periodKey, $scopeKey);
        $w = (int) ($row->w ?? $base['w'] ?? 0);
        $l = (int) ($row->l ?? $base['l'] ?? 0);
        $dollars = (int) ($row->dollars ?? $base['dollars'] ?? 0);
        $oldW = $w;
        $oldL = $l;
        $oldDollars = $dollars;

        if ($value !== null) {
            if ($field === 'w') {
                $w = max(0, $value);
            } else {
                $l = max(0, $value);
            }
        } else {
            $delta = $delta === 0 ? 1 : $delta;
            if ($field === 'w') {
                $w = max(0, $w + $delta);
                $dollars += $delta * self::PANEL_STAKE;
            } else {
                $l = max(0, $l + $delta);
                $dollars -= $delta * self::PANEL_STAKE;
            }
        }

        $this->repository->upsertPanelOverride($seasonYear, $periodKey, $scopeKey, [
            'w'          => $w,
            'l'          => $l,
            'dollars'    => $dollars,
            'updated_by' => $userId,
        ]);

        if ($period === 'last_week') {
            $this->repository->upsertPanelOverride($seasonYear, 'last_week', $scopeKey, [
                'w'          => $w,
                'l'          => $l,
                'dollars'    => $dollars,
                'updated_by' => $userId,
            ]);
        }

        if ($period === 'daily') {
            $this->cascadeRollupsFromDailyDelta($viewDate, [
                'w'       => $w - $oldW,
                'l'       => $l - $oldL,
                'dollars' => $dollars - $oldDollars,
            ], $userId, $seasonYear);
        }

        if ($period === 'ytd') {
            $this->repository->upsertPanelOverride($seasonYear, 'pnl', $this->panelScopeKey('pnl', $viewDate), [
                'w'          => $w,
                'l'          => $l,
                'dollars'    => $dollars,
                'updated_by' => $userId,
            ]);
        }

        return $this->panelForViewDate($viewDate, $seasonYear);
    }

    /**
     * @param  array<string, array{w?:int,l?:int,dollars?:int}>  $payload
     * @return array{today: array, yesterday: array}
     */
    public function savePanel(string $viewDate, array $payload, ?int $userId, int $seasonYear = 2026): array
    {
        $before = $this->panelForViewDate($viewDate, $seasonYear);
        $dailyDelta = isset($payload['daily'])
            ? $this->panelBlockDelta($before['daily'], $payload['daily'])
            : ['w' => 0, 'l' => 0, 'dollars' => 0];

        foreach (['daily', 'weekly', 'last_week', 'ytd', 'pnl'] as $period) {
            if (! isset($payload[$period])) {
                continue;
            }

            $block = $payload[$period];
            if (
                $period !== 'daily'
                && $period !== 'last_week'
                && $this->panelBlockHasDelta($dailyDelta)
                && $this->panelBlockEquals($block, $before[$period])
            ) {
                $block = $this->applyPanelBlockDelta($before[$period], $dailyDelta);
            }

            $scopeKey = $period === 'last_week'
                ? Mlb2026PnLBoard::previousWeekRange($viewDate)['start']
                : $this->panelScopeKey($period, $viewDate);
            $periodKey = $period === 'last_week' ? 'weekly' : $period;

            $blockData = [
                'w'          => max(0, (int) ($block['w'] ?? 0)),
                'l'          => max(0, (int) ($block['l'] ?? 0)),
                'dollars'    => (int) ($block['dollars'] ?? 0),
                'updated_by' => $userId,
            ];

            $this->repository->upsertPanelOverride($seasonYear, $periodKey, $scopeKey, $blockData);

            if ($period === 'last_week') {
                $this->repository->upsertPanelOverride($seasonYear, 'last_week', $scopeKey, $blockData);
            }

            if ($period === 'pnl') {
                $this->repository->upsertPanelOverride($seasonYear, 'ytd', $this->panelScopeKey('ytd', $viewDate), [
                    'w'          => max(0, (int) ($block['w'] ?? 0)),
                    'l'          => max(0, (int) ($block['l'] ?? 0)),
                    'dollars'    => (int) ($block['dollars'] ?? 0),
                    'updated_by' => $userId,
                ]);
            }
        }

        return $this->panelsForTodayYesterday($seasonYear);
    }

    /**
     * @return array{
     *   today: array{date: string, label: string, view_date: string, daily: array, weekly: array, ytd: array, pnl: array},
     *   yesterday: array{date: string, label: string, view_date: string, daily: array, weekly: array, ytd: array, pnl: array}
     * }
     */
    public function panelsForTodayYesterday(int $seasonYear = 2026): array
    {
        $today = Carbon::today()->format('Y-m-d');
        $yesterday = Carbon::yesterday()->format('Y-m-d');

        return [
            'today'     => $this->panelSlice($today, $seasonYear),
            'yesterday' => $this->panelSlice($yesterday, $seasonYear),
        ];
    }

    /**
     * @return array{date: string, label: string, view_date: string, daily: array, weekly: array, ytd: array, pnl: array}
     */
    private function panelSlice(string $date, int $seasonYear): array
    {
        $panel = $this->panelForViewDate($date, $seasonYear);

        return array_merge($panel, [
            'date'  => $date,
            'label' => Carbon::parse($date)->format('m/d'),
        ]);
    }

    /**
     * @return array{daily: array{w:int,l:int,dollars:int}, weekly: array{w:int,l:int,dollars:int}, last_week: array{w:int,l:int,dollars:int}, ytd: array{w:int,l:int,dollars:int}, pnl: array{w:int,l:int,dollars:int}}
     */
    private function computedPanelForViewDate(string $viewDate, int $seasonYear): array
    {
        $pnl = Mlb2026PnLBoard::statsForViewDate($viewDate);
        $season = Mlb2026PnLBoard::seasonCategoryStats($seasonYear);
        $scoreboard = DB::table('mlb2026_scoreboard')->where('season_year', $seasonYear)->first();

        $ytd = [
            'w'       => (int) ($season['directional']['w'] ?? $scoreboard->season_w ?? 0),
            'l'       => (int) ($season['directional']['l'] ?? $scoreboard->season_l ?? 0),
            'dollars' => (int) ($season['directional']['dollars'] ?? 0),
        ];

        $pnlBlock = [
            'w'       => (int) ($season['directional']['w'] ?? 0),
            'l'       => (int) ($season['directional']['l'] ?? 0),
            'dollars' => (int) ($season['directional']['dollars'] ?? 0),
        ];

        return [
            'daily'     => $pnl['daily'],
            'weekly'    => $pnl['weekly'],
            'last_week' => Mlb2026PnLBoard::statsForPreviousWeek($viewDate),
            'ytd'       => $ytd,
            'pnl'       => $pnlBlock,
        ];
    }

    /**
     * @param  array{w:int,l:int,dollars:int}  $computed
     * @return array{w:int,l:int,dollars:int,manual:bool}
     */
    private function resolvePanelPeriod(array $computed, string $period, string $viewDate, int $seasonYear): array
    {
        $override = $this->repository->findPanelOverride(
            $seasonYear,
            $period,
            $this->panelScopeKey($period, $viewDate)
        );

        if (! $override) {
            return array_merge($computed, ['manual' => false]);
        }

        return [
            'w'       => (int) $override->w,
            'l'       => (int) $override->l,
            'dollars' => (int) $override->dollars,
            'manual'  => true,
        ];
    }

    /**
     * @param  array{w:int,l:int,dollars:int}  $computed
     * @return array{w:int,l:int,dollars:int,display:string,manual:bool}
     */
    private function resolvePanelPnl(array $computed, string $viewDate, int $seasonYear): array
    {
        $resolved = $this->resolvePanelPeriod($computed, 'pnl', $viewDate, $seasonYear);

        return array_merge($resolved, [
            'display' => Mlb2026PnLBoard::formatPnLDisplay($resolved),
        ]);
    }

    private function panelScopeKey(string $period, string $viewDate): string
    {
        return match ($period) {
            'daily'     => Carbon::parse($viewDate)->format('Y-m-d'),
            'weekly'    => Carbon::parse($viewDate)->startOfWeek(Carbon::MONDAY)->format('Y-m-d'),
            'last_week' => $this->lastWeekScopeKey($viewDate),
            'ytd', 'pnl' => 'season',
            default => 'season',
        };
    }

    /**
     * Last Week = frozen Weekly tally for the completed Mon–Sun week (scope = that Monday).
     * Ignores stale period=last_week overrides; uses weekly lock for the prior week.
     *
     * @return array{w:int,l:int,dollars:int,manual:bool}
     */
    private function resolveLastWeekPanel(string $viewDate, int $seasonYear): array
    {
        $range = Mlb2026PnLBoard::previousWeekRange($viewDate);
        $weekScope = $range['start'];
        $computed = Mlb2026PnLBoard::statsForViewDate($range['end'])['weekly'];

        foreach (['last_week', 'weekly'] as $period) {
            $override = $this->repository->findPanelOverride($seasonYear, $period, $weekScope);
            if ($override) {
                return [
                    'w'       => (int) $override->w,
                    'l'       => (int) $override->l,
                    'dollars' => (int) $override->dollars,
                    'manual'  => true,
                ];
            }
        }

        return array_merge($computed, ['manual' => false]);
    }

    private function lastWeekScopeKey(string $viewDate): string
    {
        return Mlb2026PnLBoard::previousWeekRange($viewDate)['start'];
    }

    /**
     * @param  array{w?:int,l?:int,dollars?:int}  $before
     * @param  array{w?:int,l?:int,dollars?:int}  $after
     * @return array{w:int,l:int,dollars:int}
     */
    private function panelBlockDelta(array $before, array $after): array
    {
        return [
            'w'       => max(0, (int) ($after['w'] ?? 0)) - (int) ($before['w'] ?? 0),
            'l'       => max(0, (int) ($after['l'] ?? 0)) - (int) ($before['l'] ?? 0),
            'dollars' => (int) ($after['dollars'] ?? 0) - (int) ($before['dollars'] ?? 0),
        ];
    }

    /**
     * @param  array{w?:int,l?:int,dollars?:int}  $base
     * @param  array{w?:int,l?:int,dollars?:int}  $delta
     * @return array{w:int,l:int,dollars:int}
     */
    private function applyPanelBlockDelta(array $base, array $delta): array
    {
        return [
            'w'       => max(0, (int) ($base['w'] ?? 0) + (int) ($delta['w'] ?? 0)),
            'l'       => max(0, (int) ($base['l'] ?? 0) + (int) ($delta['l'] ?? 0)),
            'dollars' => (int) ($base['dollars'] ?? 0) + (int) ($delta['dollars'] ?? 0),
        ];
    }

    /**
     * @param  array{w?:int,l?:int,dollars?:int}  $a
     * @param  array{w?:int,l?:int,dollars?:int}  $b
     */
    private function panelBlockEquals(array $a, array $b): bool
    {
        return (int) ($a['w'] ?? 0) === (int) ($b['w'] ?? 0)
            && (int) ($a['l'] ?? 0) === (int) ($b['l'] ?? 0)
            && (int) ($a['dollars'] ?? 0) === (int) ($b['dollars'] ?? 0);
    }

    /**
     * @param  array{w?:int,l?:int,dollars?:int}  $delta
     */
    private function panelBlockHasDelta(array $delta): bool
    {
        return (int) ($delta['w'] ?? 0) !== 0
            || (int) ($delta['l'] ?? 0) !== 0
            || (int) ($delta['dollars'] ?? 0) !== 0;
    }

    /**
     * @param  array{w:int,l:int,dollars:int}  $delta
     */
    private function cascadeRollupsFromDailyDelta(
        string $viewDate,
        array $delta,
        ?int $userId,
        int $seasonYear
    ): void {
        if (! $this->panelBlockHasDelta($delta)) {
            return;
        }

        $panel = $this->panelForViewDate($viewDate, $seasonYear);

        foreach (['weekly', 'ytd', 'pnl'] as $period) {
            $block = $this->applyPanelBlockDelta($panel[$period], $delta);
            $this->repository->upsertPanelOverride($seasonYear, $period, $this->panelScopeKey($period, $viewDate), [
                'w'          => $block['w'],
                'l'          => $block['l'],
                'dollars'    => $block['dollars'],
                'updated_by' => $userId,
            ]);
        }
    }

    /**
     * @return array{entries: list<array>, issues: list<array>, teams: list<array>, sections: array, tabs: array, panel: array}
     */
    public function bundleForRange(string $from, string $to): array
    {
        $viewDate = $from === $to ? $from : $to;

        $panels = $this->panelsForTodayYesterday();

        return [
            'from'     => $from,
            'to'       => $to,
            'panel'    => $panels['today'],
            'panels'   => $panels,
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
            'entry_date'      => $payload['entry_date'],
            'team_id'         => strtoupper((string) $payload['team_id']),
            'section'         => (string) $payload['section'],
            'tab'             => (string) $payload['tab'],
            'core_wl'         => $payload['core_wl'] ?? null,
            'mrt_wl'          => $payload['mrt_wl'] ?? null,
            'field_overrides' => $this->normalizeFieldOverrides($payload['field_overrides'] ?? []),
            'hidden'          => (bool) ($payload['hidden'] ?? false),
            'created_by'      => $userId,
            'updated_by'      => $userId,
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

        $data = [
            'entry_date' => $payload['entry_date'],
            'team_id'    => strtoupper((string) $payload['team_id']),
            'section'    => (string) $payload['section'],
            'tab'        => (string) $payload['tab'],
            'core_wl'    => $payload['core_wl'] ?? null,
            'mrt_wl'     => $payload['mrt_wl'] ?? null,
            'hidden'     => (bool) ($payload['hidden'] ?? false),
            'updated_by' => $userId,
        ];

        if (array_key_exists('field_overrides', $payload)) {
            $data['field_overrides'] = $this->mergeFieldOverrides(
                is_array($entry->field_overrides) ? $entry->field_overrides : [],
                is_array($payload['field_overrides']) ? $payload['field_overrides'] : []
            );
        }

        $entry = $this->repository->updateEntry($entry, $data);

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

    private function teamNameFor(string $teamId): string
    {
        static $names = null;
        if ($names === null) {
            $names = MlbTeam::query()
                ->get(['team_id', 'name'])
                ->mapWithKeys(fn (MlbTeam $t) => [
                    strtoupper((string) $t->team_id) => (string) $t->name,
                ])
                ->all();
        }

        $key = strtoupper($teamId);

        return $names[$key] ?? $teamId;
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
            'id'              => $e->id,
            'entry_date'      => $e->entry_date->format('Y-m-d'),
            'team_id'         => $e->team_id,
            'team_name'       => $this->teamNameFor($e->team_id),
            'section'         => $e->section,
            'section_label'   => self::SECTIONS[$e->section] ?? $e->section,
            'tab'             => $e->tab,
            'tab_label'       => self::TABS[$e->tab] ?? $e->tab,
            'core_wl'         => $e->core_wl,
            'mrt_wl'          => $e->mrt_wl,
            'field_overrides' => $e->field_overrides ?? [],
            'hidden'          => (bool) $e->hidden,
            'override_summary'=> $this->overrideSummary($e),
            'updated_at'      => $e->updated_at?->toIso8601String(),
        ];
    }

    /**
     * @param  array<string, mixed>  $incoming
     * @return array<string, string>
     */
    private function normalizeFieldOverrides(array $incoming): array
    {
        $allowed = ['dayWeek', 'siteDy', 'gameNum', 'serMRT', 'serSite', 'goodLabel', 'goodVal'];
        $out = [];
        foreach ($allowed as $key) {
            if (! array_key_exists($key, $incoming)) {
                continue;
            }
            $val = trim((string) $incoming[$key]);
            if ($val !== '') {
                $out[$key] = $val;
            }
        }

        return $out;
    }

    /**
     * @param  array<string, string>  $existing
     * @param  array<string, mixed>  $incoming
     * @return array<string, string>
     */
    private function mergeFieldOverrides(array $existing, array $incoming): array
    {
        $allowed = ['dayWeek', 'siteDy', 'gameNum', 'serMRT', 'serSite', 'goodLabel', 'goodVal'];
        foreach ($allowed as $key) {
            if (! array_key_exists($key, $incoming)) {
                continue;
            }
            $val = trim((string) $incoming[$key]);
            if ($val === '') {
                unset($existing[$key]);
            } else {
                $existing[$key] = $val;
            }
        }

        return $existing;
    }

    private function overrideSummary(Mlb2026AdminGridEntry $e): string
    {
        if ($e->hidden) {
            return 'Hidden';
        }
        $labels = [
            'dayWeek'   => 'Day Week',
            'siteDy'    => 'Site Day',
            'gameNum'   => 'Game #',
            'serMRT'    => 'Series MRT',
            'serSite'   => 'Series Site',
            'goodLabel' => 'Good lbl',
            'goodVal'   => 'Good val',
        ];
        $parts = [];
        foreach (is_array($e->field_overrides) ? $e->field_overrides : [] as $k => $v) {
            $parts[] = ($labels[$k] ?? $k) . ': ' . $v;
        }

        return $parts === [] ? '—' : implode(' · ', $parts);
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
            'team_name'       => $this->teamNameFor($i->team_id),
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
