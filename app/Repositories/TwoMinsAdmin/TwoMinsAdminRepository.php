<?php

namespace App\Repositories\TwoMinsAdmin;

use App\Models\TwoMins\TwoMinsAdminAudit;
use App\Models\TwoMins\TwoMinsAdminIssue;
use App\Models\TwoMins\TwoMinsBoardRow;
use App\Models\TwoMins\TwoMinsBoardSnapshot;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * All database access for the 2 Mins admin.
 *
 * Every method is registry-driven, so one implementation covers NFL, NBA, CFB
 * and CBB instead of the four copy-pasted controllers the legacy admin uses.
 */
class TwoMinsAdminRepository
{
    /**
     * Board rows for one sport, board and day, with team display fields.
     *
     * Deliberately a LEFT join: the legacy boards use an inner join, which
     * silently drops a row whose team no longer exists. An admin needs to see
     * the broken row in order to fix it.
     */
    public function rows(string $sport, string $board, string $day): Collection
    {
        $table = $this->table($sport);
        $sections = $this->sections($sport, $board);

        $select = array_map(
            static fn (string $col) => "{$table}.{$col}",
            $this->boardColumns($sport)
        );

        return collect(
            DB::table($table)
                ->leftJoin('teams', 'teams.id', '=', "{$table}.team_id")
                ->leftJoin('teams_name', 'teams.team_id', '=', 'teams_name.team_id')
                ->select(array_merge($select, [
                    'teams.team_fullname as team_fullname',
                    'teams.team_abbreviation as team_abbreviation',
                    'teams.logo as team_logo',
                    'teams_name.team_nickname as team_nickname',
                    'teams_name.team_location as team_location',
                ]))
                ->where("{$table}.game", $day)
                ->whereIn("{$table}.category", $sections)
                ->orderByRaw("FIELD({$table}.category, " . $this->placeholders($sections) . ')', $sections)
                // Game_Number is a string column, so a plain sort puts '10'
                // before '9'. Cast so the grid matches the board's intent.
                ->orderByRaw("CAST({$table}.Game_Number AS UNSIGNED)")
                ->orderBy("{$table}.id")
                ->get()
        );
    }

    /**
     * The header row that carries the board date and week W-L strings.
     *
     * It is keyed by a team id that happens to point at an unrelated team, so it
     * must never be treated as a normal row.
     */
    public function sentinel(string $sport, string $board, string $day): ?object
    {
        $table = $this->table($sport);
        $teamId = config("twomins_admin.sentinel_team_ids.{$board}");

        if ($teamId === null) {
            return null;
        }

        return DB::table($table)
            ->where('game', $day)
            ->where('team_id', $teamId)
            ->first();
    }

    /**
     * Team options for the picker, honouring each sport's whitelist.
     */
    public function teams(string $sport): Collection
    {
        $cfg = $this->sportConfig($sport);

        $query = DB::table('teams')
            ->where('sport_id', $cfg['sport_id'])
            ->where('league_id', $cfg['league_id']);

        if (! empty($cfg['team_ids'])) {
            // SDXperts sits outside the whitelist but the legacy admin offers it.
            $query->where(function ($q) use ($cfg) {
                $q->whereIn('team_id', $cfg['team_ids'])
                    ->orWhere('team_name', 'SDXperts');
            });
        }

        return collect(
            $query->orderBy('team_fullname')
                ->get(['id', 'team_id', 'team_name', 'team_fullname', 'team_abbreviation', 'logo'])
        );
    }

    public function find(string $sport, int $id): ?TwoMinsBoardRow
    {
        return TwoMinsBoardRow::forSport($sport)
            ->newQuery()
            ->find($id);
    }

    public function create(string $sport, array $attributes): TwoMinsBoardRow
    {
        $row = TwoMinsBoardRow::forSport($sport);
        $row->fill($attributes);
        $row->save();

        return $row;
    }

    /**
     * Raw rows for a whole day, used by the snapshot before a rollover.
     */
    public function rawDay(string $sport, string $day): Collection
    {
        return collect(
            DB::table($this->table($sport))
                ->where('game', $day)
                ->orderBy('id')
                ->get()
        );
    }

    public function deleteDay(string $sport, string $day): int
    {
        return DB::table($this->table($sport))
            ->where('game', $day)
            ->delete();
    }

    public function promoteDay(string $sport, string $from, string $to): int
    {
        return DB::table($this->table($sport))
            ->where('game', $from)
            ->update(['game' => $to, 'updated_at' => now()]);
    }

    /* ---------------------------------------------------------------- audit */

    public function writeAudit(array $entries): void
    {
        if ($entries === []) {
            return;
        }

        foreach ($entries as $entry) {
            TwoMinsAdminAudit::create($entry);
        }
    }

    /**
     * Audit rows inside a window, for the Analyze panel.
     */
    public function auditSince(string $sport, string $since, ?string $board = null): EloquentCollection
    {
        return TwoMinsAdminAudit::query()
            ->where('sport', $sport)
            ->when($board !== null, fn ($q) => $q->where('board', $board))
            ->where('created_at', '>=', $since)
            ->orderByDesc('created_at')
            ->get();
    }

    /* --------------------------------------------------------------- issues */

    public function issues(string $sport, ?string $board = null, int $limit = 200): EloquentCollection
    {
        return TwoMinsAdminIssue::query()
            ->where('sport', $sport)
            ->when($board !== null, fn ($q) => $q->where('board', $board))
            ->orderByDesc('issue_date')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    public function createIssue(array $attributes): TwoMinsAdminIssue
    {
        return TwoMinsAdminIssue::create($attributes);
    }

    public function findIssue(string $id): ?TwoMinsAdminIssue
    {
        return TwoMinsAdminIssue::find($id);
    }

    public function issuesSince(string $sport, string $since, ?string $board = null): EloquentCollection
    {
        return TwoMinsAdminIssue::query()
            ->where('sport', $sport)
            ->when($board !== null, fn ($q) => $q->where('board', $board))
            ->where('issue_date', '>=', $since)
            ->orderByDesc('issue_date')
            ->get();
    }

    /* ------------------------------------------------------------ snapshots */

    public function createSnapshot(array $attributes): TwoMinsBoardSnapshot
    {
        return TwoMinsBoardSnapshot::create($attributes);
    }

    public function snapshotExists(string $sport, string $date, string $day): bool
    {
        return TwoMinsBoardSnapshot::query()
            ->where('sport', $sport)
            ->where('snapshot_date', $date)
            ->where('day', $day)
            ->exists();
    }

    /* ---------------------------------------------------------------- shape */

    /**
     * Columns the admin reads back for a row: the shared set plus whichever
     * extras that sport's table carries (only NBA has any).
     */
    public function boardColumns(string $sport): array
    {
        $cfg = $this->sportConfig($sport);

        return array_values(array_unique(array_merge(
            [
                'id',
                'team_id',
                'category',
                'game',
                'status',
                'hidden',
                'created_at',
                'updated_at',
            ],
            config('twomins_admin.editable_fields', []),
            $cfg['extra_fields'] ?? []
        )));
    }

    public function table(string $sport): string
    {
        return $this->sportConfig($sport)['table'];
    }

    public function sections(string $sport, string $board): array
    {
        return (array) ($this->sportConfig($sport)['sections'][$board] ?? []);
    }

    private function sportConfig(string $sport): array
    {
        $cfg = config("twomins_admin.sports.{$sport}");

        if (! is_array($cfg)) {
            throw new InvalidArgumentException("Unknown 2 Mins sport [{$sport}].");
        }

        return $cfg;
    }

    private function placeholders(array $values): string
    {
        return implode(',', array_fill(0, count($values), '?'));
    }
}
