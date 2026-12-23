<?php

namespace App\Console\Commands\Tokens;

use App\Models\Tokens\TokenLedgerEntry;
use App\Models\User;
use App\Services\Tokens\TokenLedgerService;
use App\Support\Tokens\TokenColour;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Give every balance that predates the ledger an entry explaining it.
 *
 * Asked for by Eric, 2026-12-19, before the MR merges.
 *
 * Balances lived in three columns on `users` long before token_ledger_entries
 * existed. Those tokens are real and spendable, but nothing in the ledger
 * accounts for them, so TokenLedgerService::reconcile() reports a mismatch for
 * every one of those members - permanently, and identically to how it would
 * report a genuine bug. A reconcile that is always red tells you nothing on
 * the day it matters.
 *
 * This writes one `opening` entry per member per colour for the difference,
 * after which the ledger explains the balance and reconcile() is a real check
 * again.
 *
 *     php artisan tokens:opening-balances            # report only
 *     php artisan tokens:opening-balances --write    # write the entries
 *
 * ## Why it is safe to run twice
 *
 * It writes the DIFFERENCE between the column and the ledger, so once an
 * opening entry exists the difference is zero and a second run writes
 * nothing. It is not "has this run before" - it is "does this still not add
 * up", which is also what makes it safe to run after real activity has
 * started.
 *
 * ## What it will not do
 *
 * It only ever writes entries that make the ledger agree with the column it
 * already found. It never changes a balance. If a column is somehow lower
 * than the ledger, that is a real discrepancy and not an opening balance, so
 * it is reported and left alone.
 */
class OpeningBalances extends Command
{
    protected $signature = 'tokens:opening-balances
        {--write : Write the entries. Without this, nothing is changed}
        {--chunk=200 : How many members to read at a time}';

    protected $description = 'Explain pre-ledger token balances with one opening entry each.';

    public function handle(TokenLedgerService $ledger): int
    {
        $write = (bool) $this->option('write');
        $chunk = max(1, (int) $this->option('chunk'));

        // Every member holding anything at all. Members with nothing need no
        // opening entry - zero already agrees with an empty ledger.
        $columns = array_map(fn (string $c): string => TokenColour::column($c), TokenColour::ALL);

        $query = User::query()->where(function ($q) use ($columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, '>', 0);
            }
        });

        $holders = 0;
        $needing = 0;
        $written = 0;
        $tokens = 0;
        $discrepancies = [];

        $query->chunkById($chunk, function ($users) use (
            $ledger, $write, &$holders, &$needing, &$written, &$tokens, &$discrepancies
        ) {
            // One query for the whole chunk, not one per member.
            $sums = TokenLedgerEntry::query()
                ->whereIn('user_id', $users->pluck('id'))
                ->groupBy('user_id', 'colour')
                ->selectRaw('user_id, colour, SUM(delta) AS total')
                ->get()
                ->groupBy('user_id');

            foreach ($users as $user) {
                $holders++;
                $ledgerByColour = ($sums[$user->id] ?? collect())->pluck('total', 'colour');
                $short = [];

                foreach (TokenColour::ALL as $colour) {
                    $column = (int) $user->{TokenColour::column($colour)};
                    $recorded = (int) ($ledgerByColour[$colour] ?? 0);
                    $difference = $column - $recorded;

                    if ($difference > 0) {
                        $short[$colour] = $difference;
                    } elseif ($difference < 0) {
                        // The ledger says MORE than the column holds. Not an
                        // opening balance - something took tokens without
                        // writing an entry, or an entry was written twice.
                        $discrepancies[] = [
                            'user_id' => $user->id,
                            'colour' => $colour,
                            'column' => $column,
                            'ledger' => $recorded,
                        ];
                    }
                }

                if ($short === []) {
                    continue;
                }

                $needing++;

                if (! $write) {
                    continue;
                }

                // One transaction per member, so a member is never left half
                // explained.
                DB::transaction(function () use ($ledger, $user, $short, &$written, &$tokens) {
                    foreach ($short as $colour => $difference) {
                        // recordOpening, NOT credit: the tokens are already in
                        // the column. credit() would add them a second time -
                        // 58 became 116 the first time this was written.
                        $ledger->recordOpening($user, $colour, $difference, [
                            'why' => 'Balance held before the ledger existed.',
                            'recorded_at' => now()->toIso8601String(),
                        ]);
                        $written++;
                        $tokens += $difference;
                    }
                });
            }
        });

        $this->newLine();
        $this->line(sprintf('  holders %d / needing an opening entry %d', $holders, $needing));

        if ($discrepancies !== []) {
            $this->newLine();
            $this->error(sprintf(
                '  %d balance(s) where the LEDGER says more than the column holds.',
                count($discrepancies)
            ));
            $this->line('  These are not opening balances. Nothing was written for them.');

            foreach (array_slice($discrepancies, 0, 20) as $d) {
                $this->line(sprintf(
                    '    user %d  %s  column %d  ledger %d',
                    $d['user_id'],
                    $d['colour'],
                    $d['column'],
                    $d['ledger']
                ));
            }
        }

        $this->newLine();

        if (! $write) {
            $this->info($needing > 0
                ? sprintf('  Nothing written. Re-run with --write to record %d member(s).', $needing)
                : '  Nothing to do - every balance is already explained.');

            return $discrepancies === [] ? self::SUCCESS : self::FAILURE;
        }

        $this->info(sprintf('  wrote %d entry(ies) covering %d token(s).', $written, $tokens));

        // Non-zero only for a real discrepancy, so a clean run is quiet.
        return $discrepancies === [] ? self::SUCCESS : self::FAILURE;
    }
}
