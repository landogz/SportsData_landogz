<?php

namespace App\Services\TwoMinsAdmin;

use App\Models\TwoMins\TwoMinsLedgerAudit;
use App\Models\alltime;
use App\Services\TwoMinutes\TwoMinutesService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Writes to the golden 2 Mins win-loss ledger, with provenance.
 *
 * The ledger lives in `alltimes` (category = '2minutes') and is what
 * /twominutes_overall, the public Y'day views and the lobby KPI all read. Those
 * rows carry created_at and updated_at, but nothing records WHO changed a figure
 * or what it was before — which makes "results are added, never edited"
 * impossible to verify.
 *
 * Every write goes through here so that claim becomes checkable. The trail
 * starts now; it is not backfilled.
 */
class TwoMinsLedgerService
{
    /** The ledger's own fields, as opposed to bookkeeping columns. */
    private const FIELDS = ['date', 'win', 'loss', 'profit', 'sport_name', 'wager_type'];

    /** @var array<int, string> */
    public const WAGER_TYPES = ['ATS', 'OU', 'SU'];

    public function __construct(
        private TwoMinutesService $twoMinutes
    ) {}

    public function create(array $data): alltime
    {
        return DB::transaction(function () use ($data) {
            $date = $this->normaliseDate($data['date'] ?? null);

            $row = alltime::create([
                'date' => $date,
                'win' => $data['win'] ?? 0,
                'loss' => $data['loss'] ?? 0,
                'profit' => $data['profit'] ?? 0,
                'category' => '2minutes',
                'sport' => '2minutes',
                'sport_name' => $data['sport_name'] ?? null,
                'wager_type' => $this->normaliseWagerType($data['wager_type'] ?? null),
                // The legacy form never set this, so new rows landed with a null
                // season and dropped out of every season-scoped read.
                'season_year' => $this->seasonFor($date),
            ]);

            $this->audit($row, TwoMinsLedgerAudit::ACTION_CREATE, null, null, null);

            return $row;
        });
    }

    /**
     * An edit to an existing figure, recorded field by field with the prior
     * value. This is the case the ledger could not previously prove.
     */
    public function update(int $id, array $data): alltime
    {
        return DB::transaction(function () use ($id, $data) {
            $row = alltime::find($id);

            if (! $row) {
                throw new RuntimeException('Ledger entry not found.');
            }

            $changes = [];
            foreach (self::FIELDS as $field) {
                if (! array_key_exists($field, $data)) {
                    continue;
                }

                $new = match ($field) {
                    'date' => $this->normaliseDate($data[$field]),
                    'wager_type' => $this->normaliseWagerType($data[$field]),
                    default => $data[$field],
                };
                $old = $row->getAttribute($field);

                if ((string) $old !== (string) $new) {
                    $changes[$field] = [(string) $old, (string) $new];
                    $row->setAttribute($field, $new);
                }
            }

            if ($changes === []) {
                return $row;
            }

            if (array_key_exists('date', $changes)) {
                $row->season_year = $this->seasonFor($row->date);
            }

            $row->save();

            foreach ($changes as $field => [$old, $new]) {
                $this->audit($row, TwoMinsLedgerAudit::ACTION_UPDATE, $field, $old, $new);
            }

            return $row;
        });
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {
            $row = alltime::find($id);

            if (! $row) {
                throw new RuntimeException('Ledger entry not found.');
            }

            // Audited before the delete so the figures survive it.
            $this->audit(
                $row,
                TwoMinsLedgerAudit::ACTION_DELETE,
                null,
                sprintf('%s-%s (%s)', $row->win, $row->loss, $row->profit),
                null
            );

            $row->delete();
        });
    }

    /**
     * The recorded history for one entry, so an edit can be inspected rather
     * than taken on trust.
     */
    public function history(int $id): array
    {
        return TwoMinsLedgerAudit::query()
            ->where('alltimes_id', $id)
            ->orderBy('created_at')
            // Entries written in the same second tie on the timestamp, so order
            // by the lifecycle too; otherwise a create can sort after its edits.
            ->orderByRaw("FIELD(action, 'create', 'update', 'delete')")
            ->get()
            ->map(fn (TwoMinsLedgerAudit $a) => [
                'action' => $a->action,
                'field' => $a->field,
                'old_value' => $a->old_value,
                'new_value' => $a->new_value,
                'actor' => $a->actor_name,
                'at' => $a->created_at?->toDateTimeString(),
            ])
            ->all();
    }

    private function audit(alltime $row, string $action, ?string $field, ?string $old, ?string $new): void
    {
        TwoMinsLedgerAudit::create([
            'alltimes_id' => $row->id,
            'action' => $action,
            'entry_date' => $row->date,
            'sport_name' => $row->sport_name,
            'field' => $field,
            'old_value' => $old,
            'new_value' => $new,
            'actor_id' => Auth::id(),
            'actor_name' => Auth::user()->name ?? null,
        ]);
    }

    private function seasonFor($date): int
    {
        return $date
            ? (int) Carbon::parse($date)->year
            : $this->twoMinutes->currentSeason();
    }

    private function normaliseDate($date): ?string
    {
        if (empty($date)) {
            return null;
        }

        return Carbon::parse($date)->toDateString();
    }

    /**
     * Marc terms only: ATS · OU · SU. Blank / unknown → ATS.
     */
    private function normaliseWagerType($type): string
    {
        $type = strtoupper(trim((string) ($type ?? '')));

        return in_array($type, self::WAGER_TYPES, true) ? $type : 'ATS';
    }
}
