<?php

namespace App\Console\Commands;

use App\Models\Picks\PicksOrder;
use App\Services\Picks\StorefrontCatalogueService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Re-send settlements the Experts app never received.
 *
 * `picks:collect-paw` captures or voids a hold and then reports the result
 * upstream, where capper share is computed. Reporting is deliberately the last
 * step and deliberately cannot undo the first: the money has already moved, so
 * a reporting outage is caught, counted as `unreported`, and the run carries
 * on settling the remaining holds.
 *
 * That leaves a gap the collector itself cannot close. It has already moved
 * past the order; nothing revisits it. Until this command existed, the
 * collector's own warning — "capper share will be short until replayed" —
 * named a thing that did not exist.
 *
 * What is actually wrong in that state is narrow and worth being precise
 * about: the buyer is charged correctly, the order row is correct, and the
 * pick is delivered. Only `sd_purchases.status` upstream still reads PENDING,
 * so Admin → Capper Sales counts that order's full amount as gross whether the
 * play won or lost. It understates a winning capper and inflates a losing one.
 *
 * The verdict is read back from the order, never re-decided. `settle_purchase`
 * answers 409 to SETTLED → VOID or the reverse, which is correct of it — the
 * two sides disagreeing about whether money moved needs a person. Re-deriving
 * the verdict here would be the way to cause exactly that.
 *
 * A repeat of a settlement that did land is safe: upstream is idempotent by
 * `order_ref` and answers 200 with `"duplicate": true`. So replaying is the
 * cheap side of the trade — reporting twice costs nothing, never reporting
 * costs a capper money.
 *
 *     php artisan picks:replay-settlements --dry-run
 *     php artisan picks:replay-settlements
 *
 * Not scheduled. An unreported settlement means something upstream was broken,
 * and the fix belongs with a person who has just fixed it — not with a timer
 * that hides how often it happens.
 */
class ReplaySettlements extends Command
{
    protected $signature = 'picks:replay-settlements
        {--days=90 : How far back to look for unreported settlements}
        {--limit=500 : Most settlements to replay in one run}
        {--dry-run : List what would be sent, send nothing}
        {--order= : Replay one order_ref only, ignoring --days}
        {--include-parked : Retry settlements parked after repeated failures}';

    protected $description = 'Re-report settlements the Experts app never received.';

    /**
     * Consecutive replay failures after which an order is left alone.
     *
     * Same reasoning as the collector's cap, for the same reason: an order
     * that can never report — a 409 because the two sides disagree, an
     * order_ref upstream has no row for — should stop consuming runs and
     * start being visible. Parked is not resolved. --include-parked picks it
     * back up once the cause is fixed.
     */
    private const MAX_FAILURES = 5;

    /** Order status to the settlement status upstream expects. */
    private const UPSTREAM = [
        PicksOrder::STATUS_CAPTURED => 'SETTLED',
        PicksOrder::STATUS_VOIDED => 'VOID',
    ];

    /** The collector's own word for each, used to cross-check. */
    private const VERDICT = [
        PicksOrder::STATUS_CAPTURED => 'capture',
        PicksOrder::STATUS_VOIDED => 'void',
    ];

    public function __construct(protected StorefrontCatalogueService $catalogue)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');

        // The guard that makes this command safe to run at all.
        //
        // settlePurchase() returns SUCCESS when upstream reporting is off —
        // correctly, because with no sale filed there is nothing to settle and
        // that is not a failure. But a replay takes success to mean "reported"
        // and clears the flag. Run this with reporting off and the entire
        // backlog would be marked reported without one request leaving the
        // machine, destroying the only record of what still needs sending.
        if (! $dry && ! config('picks.purchase_api_active')) {
            $this->error('Upstream reporting is off (PICKS_PURCHASE_API_ACTIVE).');
            $this->line('  A replay would mark every pending settlement as reported without');
            $this->line('  sending anything, and the backlog would be gone. Turn reporting on');
            $this->line('  first, or use --dry-run to see what is waiting.');

            return self::FAILURE;
        }

        $orders = $this->pending();

        if ($orders->isEmpty()) {
            $this->info('reported 0 / failed 0 / parked 0 / skipped 0 — nothing waiting to be replayed.');

            return self::SUCCESS;
        }

        $reported = $failed = $parked = $skipped = 0;

        foreach ($orders as $order) {
            $settled = (array) data_get($order->meta, 'settled', []);
            $status = (string) $order->status;
            $upstream = self::UPSTREAM[$status] ?? null;

            if ($upstream === null) {
                // Cannot happen through pending()'s filter, but a hand-edited
                // row could reach here and must not be guessed at.
                $this->warn(sprintf('  skip %s — status %s is not a settled state.', $order->order_ref, $status));
                $skipped++;

                continue;
            }

            // The order row and the collector's note must agree about what
            // happened. If they do not, one of them is wrong about whether
            // money moved, and sending either answer upstream makes it worse.
            $verdict = (string) ($settled['verdict'] ?? '');
            if ($verdict !== '' && $verdict !== self::VERDICT[$status]) {
                $this->warn(sprintf(
                    '  skip %s — status is %s but the settlement note says "%s". Needs a person.',
                    $order->order_ref,
                    $status,
                    $verdict
                ));
                Log::error('picks.replay_verdict_mismatch', [
                    'order_ref' => $order->order_ref,
                    'status' => $status,
                    'verdict' => $verdict,
                ]);
                $skipped++;

                continue;
            }

            $failures = (int) ($settled['replay_failures'] ?? 0);

            if ($dry) {
                $this->line(sprintf(
                    '  [dry run] %s → %s%s  (%s)',
                    $order->order_ref,
                    $upstream,
                    $failures > 0 ? sprintf('  after %d failure(s)', $failures) : '',
                    (string) ($settled['report_message'] ?? 'no reason recorded')
                ));
                $reported++;

                continue;
            }

            try {
                $result = $this->catalogue->settlePurchase(
                    (string) $order->order_ref,
                    (string) $order->member_ref,
                    $upstream,
                    [
                        'outcome' => (string) ($settled['outcome'] ?? ''),
                        'payment_ref' => (string) $order->gateway_transaction_id,
                        'amount_cents' => (int) $order->amount_cents,
                        // Tells the far side this is a late re-send rather
                        // than a settlement it somehow missed in real time.
                        'replay' => true,
                    ]
                );
            } catch (\Throwable $e) {
                $result = ['status' => false, 'message' => $e->getMessage()];
            }

            $message = (string) ($result['message'] ?? '');

            if ($result['status']) {
                $this->writeSettled($order, $settled, [
                    'reported' => true,
                    'report_message' => $message,
                    'replayed_at' => now('America/New_York')->toDateTimeString(),
                    'replay_failures' => 0,
                ]);
                $reported++;

                continue;
            }

            $failures++;
            $this->writeSettled($order, $settled, [
                'reported' => false,
                'report_message' => $message,
                'replay_failures' => $failures,
            ]);

            Log::error('picks.replay_failed', [
                'order_ref' => $order->order_ref,
                'status' => $upstream,
                'failures' => $failures,
                'message' => $message,
            ]);

            if ($failures >= self::MAX_FAILURES) {
                $this->warn(sprintf(
                    '  parked %s after %d failures: %s',
                    $order->order_ref,
                    $failures,
                    $message
                ));
                $parked++;
            } else {
                $this->warn(sprintf('  failed %s: %s', $order->order_ref, $message));
            }

            $failed++;
        }

        if ($parked > 0) {
            $this->warn(sprintf(
                '  %d order(s) parked — fix the cause, then re-run with --include-parked.',
                $parked
            ));
        }

        $this->info(sprintf(
            '%sreported %d / failed %d / parked %d / skipped %d',
            $dry ? '[dry run] ' : '',
            $reported,
            $failed,
            $parked,
            $skipped
        ));

        // Non-zero so a person running this after fixing an outage sees that
        // it is not finished, rather than reading the counts as a success.
        return ($failed > 0 || $skipped > 0) ? self::FAILURE : self::SUCCESS;
    }

    /**
     * Settled orders whose settlement never reached the Experts app.
     *
     * `meta.settled.reported` is written by the collector as a real boolean,
     * so the JSON comparison is against false, not 0 or "false". An order
     * settled before that field existed has no `settled` key at all and is
     * deliberately not matched: it predates reporting entirely and replaying
     * it would file sales nobody is expecting.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, PicksOrder>
     */
    private function pending()
    {
        $query = PicksOrder::query()
            ->whereIn('status', [PicksOrder::STATUS_CAPTURED, PicksOrder::STATUS_VOIDED])
            ->where('meta->settled->reported', false)
            ->orderBy('id')
            ->limit(max(1, (int) $this->option('limit')));

        if (! $this->option('include-parked')) {
            // MySQL JSON: a missing key is NULL, which fails a < comparison,
            // so the coalesce keeps never-failed rows in the result.
            $query->whereRaw(
                'COALESCE(JSON_EXTRACT(meta, "$.settled.replay_failures"), 0) < ?',
                [self::MAX_FAILURES]
            );
        }

        if ($ref = $this->option('order')) {
            return $query->where('order_ref', $ref)->get();
        }

        return $query
            ->where('created_at', '>=', now()->subDays(max(1, (int) $this->option('days'))))
            ->get();
    }

    /**
     * Merge into meta.settled without disturbing the rest of meta — the
     * delivery snapshot and the gateway notes live alongside it.
     *
     * @param  array<string, mixed>  $settled
     * @param  array<string, mixed>  $changes
     */
    private function writeSettled(PicksOrder $order, array $settled, array $changes): void
    {
        $order->update([
            'meta' => array_merge((array) $order->meta, [
                'settled' => array_merge($settled, $changes),
            ]),
        ]);
    }
}
