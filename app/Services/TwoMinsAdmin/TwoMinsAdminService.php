<?php

namespace App\Services\TwoMinsAdmin;

use App\Models\TwoMins\TwoMinsAdminAudit;
use App\Models\TwoMins\TwoMinsBoardRow;
use App\Repositories\TwoMinsAdmin\TwoMinsAdminRepository;
use App\Repositories\TwoMinutes\TwoMinutesRepository;
use App\Services\TwoMinutes\TwoMinutesService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

/**
 * Business logic for the 2 Mins admin.
 *
 * The boards are edited in place -- unlike MLB 2026 there is no engine to
 * override -- so this service is also the only place that records what changed.
 * Those audit rows are the entire basis of the Analyze panel, because the board
 * tables themselves keep no history: the rollover hard-deletes yesterday and
 * there is no date column to trend against.
 */
class TwoMinsAdminService
{
    public function __construct(
        private TwoMinsAdminRepository $repository,
        private TwoMinutesService $ledger,
        private TwoMinutesRepository $ledgerRepository,
        private TwoMinsLedgerService $ledgerWriter
    ) {}

    /**
     * Everything the admin page needs for one sport, board and day.
     */
    public function bundle(string $sport, string $board, string $day): array
    {
        $this->assertSport($sport);
        $this->assertBoard($board);
        $this->assertDay($day);

        $rows = $this->repository->rows($sport, $board, $day);
        $sentinel = $this->repository->sentinel($sport, $board, $day);
        $sections = $this->repository->sections($sport, $board);

        return [
            'sport' => $sport,
            'board' => $board,
            'day' => $day,
            'meta' => $this->meta($sport),
            'sections' => $sections,
            'section_counts' => $this->sectionCounts($rows, $sections),
            'rows' => $rows->map(fn ($row) => $this->presentRow($row))->values()->all(),
            'header' => $this->presentSentinel($sentinel),
            'panel' => $this->panel($sport, $day),
            'issues' => $this->repository->issues($sport, $board)->map(
                fn ($issue) => [
                    'id' => $issue->id,
                    'team_id' => $issue->team_id,
                    'team_name' => $issue->team_name,
                    'section' => $issue->section,
                    'issue_date' => $issue->issue_date?->toDateString(),
                    'description' => $issue->description,
                    'display_change' => (bool) $issue->display_change,
                    'created_by_name' => $issue->created_by_name,
                ]
            )->values()->all(),
        ];
    }

    /**
     * Registry data the page needs to build its pickers.
     */
    public function meta(string $sport): array
    {
        $this->assertSport($sport);

        $sports = [];
        foreach ((array) config('twomins_admin.sports') as $key => $cfg) {
            $sports[$key] = [
                'key' => $key,
                'label' => $cfg['label'],
                'public_url' => $cfg['public_url'] ?? null,
            ];
        }

        $cfg = config("twomins_admin.sports.{$sport}");

        return [
            'sports' => $sports,
            'boards' => (array) config('twomins_admin.boards'),
            'days' => (array) config('twomins_admin.days'),
            'statuses' => (array) config('twomins_admin.statuses'),
            'sections' => $cfg['sections'],
            'editable_fields' => (array) config('twomins_admin.editable_fields'),
            'extra_fields' => (array) ($cfg['extra_fields'] ?? []),
            // Only the team fields this sport actually has a column for, so the
            // page can render them as a team picker instead of a text box.
            'team_fields' => array_values(array_intersect(
                (array) config('twomins_admin.team_fields'),
                array_merge(
                    (array) config('twomins_admin.editable_fields'),
                    (array) ($cfg['extra_fields'] ?? [])
                )
            )),
            'teams' => $this->repository->teams($sport)->map(fn ($team) => [
                'id' => (int) $team->id,
                // A handful of college rows carry neither name; without the last
                // fallback they became a blank, unsearchable line in the picker.
                'label' => $team->team_fullname
                    ?: ($team->team_name ?: ($team->team_abbreviation ?: 'Team #'.(int) $team->id)),
                'logo' => $this->logoUrl($team->logo ?? null),
            ])->values()->all(),
        ];
    }

    /* ------------------------------------------------------------ mutations */

    public function createRow(string $sport, string $board, array $data): TwoMinsBoardRow
    {
        $this->assertSport($sport);
        $this->assertSection($sport, $board, $data['category'] ?? '');

        $attributes = $this->writableAttributes($sport, $data);
        $attributes['team_id'] = (int) $data['team_id'];
        $attributes['category'] = $data['category'];
        $attributes['game'] = $data['game'] ?? 'today';
        $attributes['status'] = (string) ($data['status'] ?? '');
        $attributes['hidden'] = (bool) ($data['hidden'] ?? false);

        return DB::transaction(function () use ($sport, $board, $attributes) {
            $row = $this->repository->create($sport, $attributes);

            $this->audit($sport, $board, $row, TwoMinsAdminAudit::ACTION_CREATE, [
                'section_to' => $row->category,
            ]);

            return $row;
        });
    }

    /**
     * Field edits. Only the changed fields are audited, one row per field, so
     * Analyze can rank which columns actually keep needing correction.
     */
    public function updateRow(string $sport, string $board, int $id, array $data): TwoMinsBoardRow
    {
        $row = $this->requireRow($sport, $id);
        $attributes = $this->writableAttributes($sport, $data);

        if (array_key_exists('status', $data)) {
            $attributes['status'] = (string) $data['status'];
        }

        return DB::transaction(function () use ($sport, $board, $row, $attributes) {
            $changes = $this->diff($row, $attributes);

            if ($changes === []) {
                return $row;
            }

            $row->fill($attributes);
            $row->save();

            $entries = [];
            foreach ($changes as $field => [$old, $new]) {
                $entries[] = $this->auditPayload($sport, $board, $row, TwoMinsAdminAudit::ACTION_UPDATE, [
                    'field' => $field,
                    'old_value' => $old,
                    'new_value' => $new,
                ]);
            }
            $this->repository->writeAudit($entries);

            return $row;
        });
    }

    /**
     * The header row's columns, keyed by the meaning the public board gives them.
     *
     * The sentinel row (506 for ATS, 507 for OU) reuses ordinary team columns to
     * carry the board's chrome. Only `type` survives: it is the date label the
     * public board prints as "Week 0" / "SBowl" / "Natl Champ" / "06/05".
     *
     * The sentinel also carries five win-loss label columns (category, mrt,
     * one_loss, two_loss, the_category). Those are commented out on all sixteen
     * public boards — the Y'day tab replaced them — so editing them changed
     * nothing while looking authoritative, and a second hand-typed win-loss
     * invited exactly the drift the audited ledger removes. They are no longer
     * exposed. The columns and their data are untouched, so re-adding an entry
     * here is all that is needed if a board ever prints them again.
     */
    private const HEADER_COLUMNS = [
        'board_date' => 'type',
    ];

    /**
     * Edit the board header, including the date label on the public board.
     *
     * Audited like any other row so a header that keeps needing correction shows
     * up in Analyze.
     */
    public function updateHeader(string $sport, string $board, string $day, array $fields): array
    {
        $this->assertSport($sport);
        $this->assertBoard($board);
        $this->assertDay($day);

        $sentinel = $this->repository->sentinel($sport, $board, $day);

        if ($sentinel === null) {
            throw new RuntimeException('This board has no header row for that day.');
        }

        $row = $this->requireRow($sport, (int) $sentinel->id);

        $attributes = [];
        foreach (self::HEADER_COLUMNS as $key => $column) {
            if (array_key_exists($key, $fields)) {
                $attributes[$column] = (string) ($fields[$key] ?? '');
            }
        }

        DB::transaction(function () use ($sport, $board, $row, $attributes) {
            $changes = $this->diff($row, $attributes);

            if ($changes === []) {
                return;
            }

            $row->fill($attributes);
            $row->save();

            $entries = [];
            foreach ($changes as $field => [$old, $new]) {
                $entries[] = $this->auditPayload($sport, $board, $row, TwoMinsAdminAudit::ACTION_UPDATE, [
                    'field' => 'header.'.$field,
                    'old_value' => $old,
                    'new_value' => $new,
                ]);
            }
            $this->repository->writeAudit($entries);
        });

        return $this->bundle($sport, $board, $day);
    }

    /**
     * Move a row to another section. This is a one-column update on `category`,
     * but it is audited as its own action because a repeated move is the
     * clearest signal of a quirk worth fixing upstream.
     */
    public function moveRow(string $sport, string $board, int $id, string $section): TwoMinsBoardRow
    {
        $this->assertSection($sport, $board, $section);
        $row = $this->requireRow($sport, $id);

        if ($row->category === $section) {
            return $row;
        }

        return DB::transaction(function () use ($sport, $board, $row, $section) {
            $from = (string) $row->category;
            $row->category = $section;
            $row->save();

            $this->audit($sport, $board, $row, TwoMinsAdminAudit::ACTION_MOVE, [
                'field' => 'category',
                'old_value' => $from,
                'new_value' => $section,
                'section_from' => $from,
                'section_to' => $section,
            ]);

            return $row;
        });
    }

    /**
     * Hide and Ghost are separate controls on purpose.
     *
     * Ghost swaps the team logo for a ghost image but leaves the row on the
     * board; hidden removes it. Conflating them was the confusion in the legacy
     * admin, where "remove from the display" did not remove anything.
     */
    public function updateDisplay(string $sport, string $board, int $id, array $data): TwoMinsBoardRow
    {
        $row = $this->requireRow($sport, $id);

        $attributes = [];
        if (array_key_exists('hidden', $data)) {
            $attributes['hidden'] = (bool) $data['hidden'];
        }
        if (array_key_exists('status', $data)) {
            $this->assertStatus((string) $data['status']);
            $attributes['status'] = (string) $data['status'];
        }

        return DB::transaction(function () use ($sport, $board, $row, $attributes) {
            $changes = $this->diff($row, $attributes);

            if ($changes === []) {
                return $row;
            }

            $row->fill($attributes);
            $row->save();

            $entries = [];
            foreach ($changes as $field => [$old, $new]) {
                $entries[] = $this->auditPayload($sport, $board, $row, TwoMinsAdminAudit::ACTION_DISPLAY, [
                    'field' => $field,
                    'old_value' => $old,
                    'new_value' => $new,
                ]);
            }
            $this->repository->writeAudit($entries);

            return $row;
        });
    }

    public function deleteRow(string $sport, string $board, int $id): void
    {
        $row = $this->requireRow($sport, $id);

        DB::transaction(function () use ($sport, $board, $row) {
            // Audited before the delete so the team and section survive it.
            $this->audit($sport, $board, $row, TwoMinsAdminAudit::ACTION_DELETE, [
                'section_from' => (string) $row->category,
            ]);

            $row->delete();
        });
    }

    /* --------------------------------------------------------------- issues */

    public function createIssue(string $sport, string $board, array $data): array
    {
        $this->assertSport($sport);
        $this->assertBoard($board);

        $teamName = null;
        if (! empty($data['row_id'])) {
            $row = $this->repository->find($sport, (int) $data['row_id']);
            $teamName = $row ? $this->teamLabel($sport, (int) $row->team_id) : null;
        } elseif (! empty($data['team_id'])) {
            $teamName = $this->teamLabel($sport, (int) $data['team_id']);
        }

        $issue = $this->repository->createIssue([
            'sport' => $sport,
            'board' => $board,
            'row_id' => $data['row_id'] ?? null,
            'team_id' => $data['team_id'] ?? null,
            'team_name' => $teamName,
            'section' => $data['section'] ?? null,
            'issue_date' => $data['issue_date'] ?? now()->toDateString(),
            'description' => $data['description'],
            'display_change' => (bool) ($data['display_change'] ?? false),
            'created_by' => Auth::id(),
            'created_by_name' => Auth::user()->name ?? null,
        ]);

        return ['id' => $issue->id];
    }

    public function deleteIssue(string $id): void
    {
        $issue = $this->repository->findIssue($id);

        if (! $issue) {
            throw new RuntimeException('Issue not found.');
        }

        $issue->delete();
    }

    /* ------------------------------------------------------------- rollover */

    /**
     * Promote today to yesterday, archiving first.
     *
     * The legacy rollover deletes yesterday outright, so the board keeps at most
     * one day. Snapshotting before the delete is what gives Analyze more than a
     * single day of ground truth.
     */
    public function rollover(string $sport): array
    {
        $this->assertSport($sport);

        return DB::transaction(function () use ($sport) {
            $yesterday = $this->repository->rawDay($sport, 'yesterday');
            $snapshotDate = Carbon::yesterday()->toDateString();

            if ($yesterday->isNotEmpty() && ! $this->repository->snapshotExists($sport, $snapshotDate, 'yesterday')) {
                $this->repository->createSnapshot([
                    'sport' => $sport,
                    'snapshot_date' => $snapshotDate,
                    'day' => 'yesterday',
                    'row_count' => $yesterday->count(),
                    'payload' => $yesterday->all(),
                    'actor_id' => Auth::id(),
                    'actor_name' => Auth::user()->name ?? null,
                ]);
            }

            $deleted = $this->repository->deleteDay($sport, 'yesterday');
            $promoted = $this->repository->promoteDay($sport, 'today', 'yesterday');

            $this->repository->writeAudit([[
                'sport' => $sport,
                'board' => 'ats',
                'day' => 'yesterday',
                'action' => TwoMinsAdminAudit::ACTION_ROLLOVER,
                'field' => 'game',
                'old_value' => 'today',
                'new_value' => 'yesterday',
                'actor_id' => Auth::id(),
                'actor_name' => Auth::user()->name ?? null,
            ]]);

            return [
                'archived' => $yesterday->count(),
                'deleted' => $deleted,
                'promoted' => $promoted,
            ];
        });
    }

    /* ---------------------------------------------------------------- panel */

    /**
     * The win-loss panel, read from the 2 Mins ledger rather than re-derived.
     *
     * The MLB 2026 panel keeps its windows in an overrides table that a human
     * types into. Here the season figure is summed from the ledger, so it cannot
     * drift away from what /twominutes_overall and the Y'day tab show.
     *
     * The Today / Y'day pills choose which day Edit W-L writes to, and are
     * anchored on the wall clock so they read as real dates.
     */
    public function panel(string $sport, string $day = 'today'): array
    {
        $this->assertSport($sport);
        $this->assertDay($day);

        $league = (string) config("twomins_admin.sports.{$sport}.ledger_league");
        $today = Carbon::today();
        $yesterday = $today->copy()->subDay();
        $anchor = $day === 'yesterday' ? $yesterday : $today;

        $season = $this->ledger->activeSeason();
        $entry = $this->ledgerRepository->findLeagueDay($league, $anchor->toDateString());

        return [
            'league' => $league,
            'season' => $season,
            'day' => $day,
            'anchor' => $anchor->toDateString(),
            'dates' => [
                'today' => ['iso' => $today->toDateString(), 'label' => $today->format('m/d')],
                'yesterday' => ['iso' => $yesterday->toDateString(), 'label' => $yesterday->format('m/d')],
            ],
            'windows' => [
                'full' => $this->window(
                    'Full',
                    (string) $season,
                    $this->ledgerRepository->leagueSeasonTotals($league, $season)
                ),
            ],
            'entry' => $entry === null ? null : [
                'id' => (int) $entry->id,
                'win' => (int) $entry->win,
                'loss' => (int) $entry->loss,
                'profit' => (int) $entry->profit,
            ],
            // Today and Y'day are computed in the app timezone, which can differ
            // from the wall clock of whoever files the report. Naming the day the
            // league was last logged stops an off-by-one date reading as a
            // missing report.
            'latest' => $this->latestLeagueDay($league, $anchor),
            'overall' => $this->overall(),
        ];
    }

    /**
     * The day this league was last logged, or null when it has never been or
     * when that day is the one already on screen.
     *
     * @return array{date: string, label: string, record: string, profit_display: string}|null
     */
    private function latestLeagueDay(string $league, Carbon $anchor): ?array
    {
        $row = $this->ledgerRepository->latestLeagueDay($league);

        if ($row === null || $row->date === null) {
            return null;
        }

        $date = Carbon::parse($row->date);

        if ($date->isSameDay($anchor)) {
            return null;
        }

        $profit = (int) $row->profit;

        return [
            'date' => $date->toDateString(),
            'label' => $date->format('m/d'),
            'record' => (int) $row->win.'-'.(int) $row->loss,
            'profit_display' => ($profit > 0 ? '+$' : ($profit < 0 ? '-$' : '$')).number_format(abs($profit)),
        ];
    }

    /**
     * One win-loss window, shaped for the panel chrome.
     *
     * @param array{win: int, loss: int, profit: int, days: int} $totals
     */
    private function window(string $label, string $range, array $totals): array
    {
        $win = (int) $totals['win'];
        $loss = (int) $totals['loss'];
        $profit = (int) $totals['profit'];
        $decided = $win + $loss;

        return [
            'label' => $label,
            'range_label' => $range,
            'win' => $win,
            'loss' => $loss,
            'record' => "{$win}-{$loss}",
            'profit' => $profit,
            'profit_display' => ($profit > 0 ? '+$' : ($profit < 0 ? '-$' : '$')).number_format(abs($profit)),
            'hit_rate' => $decided > 0 ? (int) round($win / $decided * 100) : 0,
            'days' => (int) $totals['days'],
            'has_data' => $decided > 0 || $profit !== 0,
        ];
    }

    /**
     * The all-league season line, unchanged from what the lobby KPI tab shows.
     */
    private function overall(): array
    {
        $combined = $this->ledger->combined();

        return [
            'season' => $combined['season'] ?? null,
            'label' => $combined['label'] ?? '2 Mins',
            'record' => $combined['record'] ?? '0-0',
            'win' => (int) ($combined['win'] ?? 0),
            'loss' => (int) ($combined['loss'] ?? 0),
            // The shared lobby formatter omits the currency symbol, so the raw
            // figure travels too and the panel formats it like its own windows.
            'profit' => (int) ($combined['profit'] ?? 0),
            'profit_display' => $combined['profit_display'] ?? '0',
            'hit_rate' => (int) ($combined['hit_rate'] ?? 0),
            'days' => (int) ($combined['days'] ?? 0),
            'latest_label' => $combined['latest_label'] ?? null,
            'has_data' => (bool) ($combined['has_data'] ?? false),
        ];
    }

    /**
     * Create or update the ledger row behind the panel for one league-day.
     *
     * Every write goes through the ledger service so it lands in
     * twomins_ledger_audit with an actor and the previous values.
     */
    public function savePanelDay(string $sport, string $day, array $figures): array
    {
        $this->assertSport($sport);
        $this->assertDay($day);

        $league = (string) config("twomins_admin.sports.{$sport}.ledger_league");
        $anchor = $day === 'yesterday'
            ? Carbon::today()->subDay()
            : Carbon::today();

        $existing = $this->ledgerRepository->findLeagueDay($league, $anchor->toDateString());

        if ($existing === null) {
            $this->ledgerWriter->create([
                'date' => $anchor->toDateString(),
                'sport_name' => $league,
                'win' => (int) $figures['win'],
                'loss' => (int) $figures['loss'],
                'profit' => (int) $figures['profit'],
            ]);
        } else {
            $this->ledgerWriter->update((int) $existing->id, [
                'win' => (int) $figures['win'],
                'loss' => (int) $figures['loss'],
                'profit' => (int) $figures['profit'],
            ]);
        }

        return $this->panel($sport, $day);
    }

    /* -------------------------------------------------------------- helpers */

    /**
     * Public URL for a team crest, or null when the row carries no logo.
     *
     * The path is not checked against disk: hundreds of college rows point at
     * an image that was never uploaded, and stat-ing every one on each request
     * would cost more than it saves. The page falls back to a monogram when the
     * image fails to load.
     */
    private function logoUrl(?string $logo): ?string
    {
        $logo = trim((string) $logo);

        return $logo === '' ? null : asset($logo);
    }

    private function presentRow(object $row): array
    {
        $isSentinel = in_array(
            (int) $row->team_id,
            array_map('intval', array_values((array) config('twomins_admin.sentinel_team_ids'))),
            true
        );

        $data = (array) $row;
        $data['id'] = (int) $row->id;
        $data['team_id'] = (int) $row->team_id;
        $data['hidden'] = (bool) $row->hidden;
        $data['status'] = (string) ($row->status ?? '');
        $data['is_sentinel'] = $isSentinel;
        // The sentinel's team id points at an unrelated team, so never show it.
        $data['team_label'] = $isSentinel
            ? 'Board header'
            : ($row->team_fullname ?: ($row->team_nickname ?: ('Team #' . (int) $row->team_id)));
        $data['team_logo'] = $isSentinel ? null : $this->logoUrl($row->team_logo ?? null);

        return $data;
    }

    private function presentSentinel(?object $row): ?array
    {
        if (! $row) {
            return null;
        }

        $header = ['id' => (int) $row->id];

        foreach (self::HEADER_COLUMNS as $key => $column) {
            $header[$key] = (string) ($row->{$column} ?? '');
        }

        return $header;
    }

    private function sectionCounts(iterable $rows, array $sections): array
    {
        $counts = array_fill_keys($sections, 0);

        foreach ($rows as $row) {
            $key = (string) $row->category;
            if (array_key_exists($key, $counts)) {
                $counts[$key]++;
            }
        }

        return $counts;
    }

    /**
     * Filter incoming data down to the columns this sport's table actually has.
     */
    private function writableAttributes(string $sport, array $data): array
    {
        $allowed = array_merge(
            (array) config('twomins_admin.editable_fields'),
            (array) config("twomins_admin.sports.{$sport}.extra_fields", [])
        );

        $out = [];
        foreach ($allowed as $field) {
            if (array_key_exists($field, $data)) {
                $out[$field] = $data[$field] === null ? '' : $data[$field];
            }
        }

        return $out;
    }

    /**
     * @return array<string, array{0:string,1:string}> field => [old, new]
     */
    private function diff(TwoMinsBoardRow $row, array $attributes): array
    {
        $changes = [];

        foreach ($attributes as $field => $new) {
            $old = $row->getAttribute($field);

            $oldCmp = is_bool($old) ? (int) $old : (string) ($old ?? '');
            $newCmp = is_bool($new) ? (int) $new : (string) ($new ?? '');

            if ((string) $oldCmp !== (string) $newCmp) {
                $changes[$field] = [(string) $oldCmp, (string) $newCmp];
            }
        }

        return $changes;
    }

    private function audit(string $sport, string $board, TwoMinsBoardRow $row, string $action, array $extra = []): void
    {
        $this->repository->writeAudit([
            $this->auditPayload($sport, $board, $row, $action, $extra),
        ]);
    }

    private function auditPayload(string $sport, string $board, TwoMinsBoardRow $row, string $action, array $extra = []): array
    {
        return array_merge([
            'sport' => $sport,
            'board' => $board,
            'day' => (string) ($row->game ?? 'today'),
            'row_id' => (int) $row->id,
            'team_id' => (int) $row->team_id,
            'team_name' => $this->teamLabel($sport, (int) $row->team_id),
            'action' => $action,
            'actor_id' => Auth::id(),
            'actor_name' => Auth::user()->name ?? null,
        ], $extra);
    }

    private function teamLabel(string $sport, int $teamId): ?string
    {
        $sentinels = array_map('intval', array_values((array) config('twomins_admin.sentinel_team_ids')));

        if (in_array($teamId, $sentinels, true)) {
            return 'Board header';
        }

        return DB::table('teams')->where('id', $teamId)->value('team_fullname');
    }

    private function requireRow(string $sport, int $id): TwoMinsBoardRow
    {
        $this->assertSport($sport);
        $row = $this->repository->find($sport, $id);

        if (! $row) {
            throw new RuntimeException('Board row not found.');
        }

        return $row;
    }

    /* ------------------------------------------------------------ assertions */

    private function assertSport(string $sport): void
    {
        if (! is_array(config("twomins_admin.sports.{$sport}"))) {
            throw new InvalidArgumentException("Unknown 2 Mins sport [{$sport}].");
        }
    }

    private function assertBoard(string $board): void
    {
        if (! array_key_exists($board, (array) config('twomins_admin.boards'))) {
            throw new InvalidArgumentException("Unknown 2 Mins board [{$board}].");
        }
    }

    private function assertDay(string $day): void
    {
        if (! array_key_exists($day, (array) config('twomins_admin.days'))) {
            throw new InvalidArgumentException("Unknown 2 Mins day [{$day}].");
        }
    }

    private function assertSection(string $sport, string $board, string $section): void
    {
        if (! in_array($section, $this->repository->sections($sport, $board), true)) {
            throw new InvalidArgumentException("Section [{$section}] is not valid for {$sport} {$board}.");
        }
    }

    private function assertStatus(string $status): void
    {
        if (! array_key_exists($status, (array) config('twomins_admin.statuses'))) {
            throw new InvalidArgumentException("Unknown status [{$status}].");
        }
    }
}
