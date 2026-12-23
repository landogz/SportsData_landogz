<?php

namespace App\Console\Commands;

use App\Models\Picks\PicksOrder;
use App\Services\Payments\AuthorizeNetGateway;
use App\Services\Picks\StorefrontCatalogueService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Settle Pay After Win holds once the play grades.
 *
 * Marc's rule: the card is charged when the pick wins, and not otherwise.
 * Checkout places an authorisation hold; this is what finally collects it.
 * Without this the holds simply expire and PAW by card is free.
 *
 *   WIN                     capture  — the buyer pays
 *   LOSS, PUSH, NO PLAY     void     — the hold is released, nothing charged
 *   PENDING, ungraded       leave    — look again next run
 *
 * That split is not a local invention. The Experts API already encodes it: its
 * get_purchase_results endpoint computes `billable` as purchase_type === 'PAW'
 * && outcome_wl === 'WIN', so on their side WIN is the only chargeable result
 * and a push or no-play is not. 42 such rows exist in the data.
 *
 * A void is not a refund. Releasing an uncaptured hold moves no money and
 * never reaches the refund ratio an acquirer watches, which is why this has
 * to run rather than be left to expiry. It is not free: Authorize.Net bills
 * its per-transaction fee on a void as on a charge, so every losing hold this
 * releases costs a dime. Cheap, but not zero — do not budget it as zero.
 *
 * Each settlement is also reported to the Experts app, which is where capper
 * share is computed (Admin::capper_sales groups sd_purchases on ecapper_id).
 * record_purchase files a PAW sale as PENDING — correctly, since at sale time
 * the card is only authorised and nobody owes anything. Nothing had ever moved
 * it off PENDING, so that report counted every PAW order's full amount as
 * gross whether the play won or lost, overstating the share of any capper
 * whose plays lose. Reporting SETTLED or VOID here is what makes gross less
 * VOID equal money actually collected.
 *
 * Grading lives in the Experts app, not here, so there is no event to hook —
 * this polls, every fifteen minutes (see Kernel). Bounded by --days so it only
 * ever looks at holds that can still change, prefetches every outcome in one
 * query rather than asking per row, and prints counts so a repeat run visibly
 * does nothing.
 *
 * A hold whose gateway call keeps failing is PARKED after MAX_FAILURES rather
 * than retried every quarter of an hour forever. Parked does not mean
 * resolved — the hold is still 'authorized' and still needs a person; it means
 * the retry has stopped being the useful part. --include-parked picks them
 * back up once the cause is fixed.
 *
 * It reads the picks table on the picks connection, NOT the experts
 * get_purchase_results endpoint, even though that endpoint exists and returns
 * a ready-made `billable`. That endpoint joins sd_purchases, the upstream copy
 * of the sale — so an order whose record_purchase call never landed (the call
 * is caught and logged, not retried, and PICKS_PURCHASE_API_ACTIVE is off
 * today) would be invisible to it: never captured, and never voided either.
 * Our own picks_orders rows are the authority on what to settle; upstream is
 * only asked for the outcome.
 *
 * The connection must therefore point at the database the Experts app grades
 * into. Locally it does not: SPORTS_DB_DATABASE is sportsdatadb, a fixture,
 * while grading happens in sports_db. Check that before trusting a run.
 */
class CollectPawHolds extends Command
{
    protected $signature = 'picks:collect-paw
        {--days=21 : How far back to look for unsettled holds}
        {--limit=500 : Most holds to settle in one run}
        {--dry-run : Decide and print, charge nothing}
        {--include-parked : Retry holds already parked after repeated failures}';

    protected $description = 'Capture Pay After Win holds that won, and void the rest.';

    /** Grading results that mean the buyer pays. */
    private const CAPTURE_ON = ['WIN'];

    /** Results that release the hold with no charge. */
    private const VOID_ON = ['LOSS', 'PUSH', 'NO PLAY'];

    /**
     * Consecutive gateway failures after which a hold is left alone.
     *
     * This command runs every fifteen minutes, so without a cap a hold that
     * can never settle — an expired authorisation, a transaction the gateway
     * has rejected for good — would be retried 96 times a day forever,
     * burying the one entry a person needs to see. A few retries absorb a
     * transient outage; past that it is not a retry problem.
     *
     * Parked is not resolved: the hold is still 'authorized' and still owed
     * attention. --include-parked picks it back up once the cause is fixed.
     */
    private const MAX_FAILURES = 5;

    public function __construct(protected StorefrontCatalogueService $catalogue)
    {
        parent::__construct();
    }

    public function handle(AuthorizeNetGateway $gateway): int
    {
        $dry = (bool) $this->option('dry-run');
        $days = max(1, (int) $this->option('days'));
        $limit = max(1, (int) $this->option('limit'));
        $retryParked = (bool) $this->option('include-parked');

        // Only holds that can still change. An older one has been released by
        // the issuer anyway and needs a person, not a retry.
        $orders = PicksOrder::query()
            ->where('purchase_type', 'PAW')
            ->where('status', PicksOrder::STATUS_AUTHORIZED)
            ->whereNotNull('gateway_transaction_id')
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('id')
            ->limit($limit)
            ->get();

        if ($orders->isEmpty()) {
            $this->info('captured 0 / voided 0 / waiting 0 / failed 0 — no holds to settle.');

            return self::SUCCESS;
        }

        // Asked only once there is something to settle.
        //
        // This check used to come first, so while the gateway was switched off
        // the scheduler logged a failure every 15 minutes with no holds in the
        // system and nothing to do. A monitor that cries wolf four times an
        // hour is a monitor nobody reads by the time it matters. Holds present
        // and no gateway is still a real failure, and still loud - the
        // difference is that it now means something.
        if (! $dry && ! $gateway->isReady()) {
            $this->error(sprintf(
                'Gateway not configured — %d hold(s) waiting and nothing attempted.',
                $orders->count()
            ));

            return self::FAILURE;
        }

        $outcomes = $this->outcomes($orders);

        $captured = $voided = $waiting = $failed = $unreported = $parked = 0;

        foreach ($orders as $order) {
            $verdict = $this->verdict($order, $outcomes);

            if ($verdict === null) {
                $waiting++;

                continue;
            }

            $failures = (int) (((array) $order->meta)['settle_failures'] ?? 0);

            if (! $dry && ! $retryParked && $failures >= self::MAX_FAILURES) {
                // Reported every run, because a parked hold is money in limbo:
                // either we are owed it or someone's card is still held.
                $parked++;
                $this->warn(sprintf(
                    '  parked %s after %d failed attempts — needs a person (--include-parked to retry)',
                    $order->order_ref,
                    $failures
                ));

                continue;
            }

            if ($dry) {
                $this->line(sprintf(
                    '  would %-7s %s  pick %-8s $%s',
                    $verdict,
                    $order->order_ref,
                    (string) ($order->pick_id ?: $order->group_key),
                    $order->amountDollars()
                ));
                $verdict === 'capture' ? $captured++ : $voided++;

                continue;
            }

            $result = $verdict === 'capture'
                ? $gateway->capture((string) $order->gateway_transaction_id, $order->amount_cents)
                : $gateway->void((string) $order->gateway_transaction_id);

            if (! $result['ok']) {
                // Left as authorized on purpose. A failed capture is money we
                // are owed and a failed void is a hold still on someone's
                // card; both want a person, not a silent status change.
                $failed++;
                // Counted on the row, not just in the log, so the cap above
                // can see it on the next tick.
                $order->update([
                    'meta' => array_merge((array) $order->meta, [
                        'settle_failures' => $failures + 1,
                        'last_settle_error' => [
                            'verdict' => $verdict,
                            'status' => $result['status'],
                            'at' => now('America/New_York')->toDateTimeString(),
                        ],
                    ]),
                ]);
                Log::error('picks.paw_settle_failed', [
                    'order_ref' => $order->order_ref,
                    'verdict' => $verdict,
                    'transaction_id' => $order->gateway_transaction_id,
                    'gateway_status' => $result['status'],
                    'failures' => $failures + 1,
                ]);
                $this->warn(sprintf('  %s %s failed: %s', $verdict, $order->order_ref, $result['status']));

                continue;
            }

            // Report it upstream so capper share counts money actually
            // collected, not every hold ever placed. After the gateway
            // confirmed, never before. Caught, not thrown: the money has
            // already moved correctly and a reporting outage must not undo
            // that or stop the remaining holds being settled.
            $reported = ['status' => false, 'message' => 'not attempted'];
            try {
                $reported = $this->catalogue->settlePurchase(
                    (string) $order->order_ref,
                    (string) $order->member_ref,
                    $verdict === 'capture' ? 'SETTLED' : 'VOID',
                    [
                        'outcome' => $this->outcomeFor($order, $outcomes),
                        'payment_ref' => (string) $order->gateway_transaction_id,
                        'amount_cents' => (int) $order->amount_cents,
                    ]
                );
            } catch (\Throwable $e) {
                $reported = ['status' => false, 'message' => $e->getMessage()];
            }

            if (! $reported['status']) {
                $unreported++;
                Log::error('picks.paw_settlement_unreported', [
                    'order_ref' => $order->order_ref,
                    'verdict' => $verdict,
                    'message' => $reported['message'],
                ]);
            }

            $order->update([
                'status' => $verdict === 'capture'
                    ? PicksOrder::STATUS_CAPTURED
                    : PicksOrder::STATUS_VOIDED,
                'captured_at' => $verdict === 'capture' ? now() : null,
                'gateway_message' => $result['message'],
                'meta' => array_merge((array) $order->meta, [
                    'settled' => [
                        'verdict' => $verdict,
                        'outcome' => $this->outcomeFor($order, $outcomes),
                        'at' => now('America/New_York')->toDateTimeString(),
                        // So an unreported settlement is findable later rather
                        // than only being a log line.
                        'reported' => (bool) $reported['status'],
                        'report_message' => (string) $reported['message'],
                    ],
                ]),
            ]);

            $verdict === 'capture' ? $captured++ : $voided++;
        }

        // A result we do not act on must be visible. Otherwise an unfamiliar
        // grading vocabulary looks exactly like "nothing to do".
        foreach ($this->unrecognised($outcomes) as $value => $count) {
            $this->warn(sprintf(
                '  unrecognised grading result "%s" on %d leg(s) — holds left alone.',
                $value,
                $count
            ));
            Log::warning('picks.paw_unknown_outcome', ['outcome' => $value, 'legs' => $count]);
        }

        if ($unreported > 0) {
            // The money is right; the upstream ledger is behind. Says so
            // plainly, because capper share is computed from that ledger.
            $this->warn(sprintf(
                '  %d settlement(s) could not be reported upstream — capper share will be short until replayed.',
                $unreported
            ));
            $this->warn('  Replay them once the cause is fixed: php artisan picks:replay-settlements');
        }

        $this->info(sprintf(
            '%scaptured %d / voided %d / waiting %d / failed %d / parked %d / unreported %d',
            $dry ? '[dry run] ' : '',
            $captured,
            $voided,
            $waiting,
            $failed,
            $parked,
            $unreported
        ));

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * Every outcome these orders need, in one query each for picks and for
     * package legs. Never one query per order.
     *
     * @param  \Illuminate\Support\Collection<int, PicksOrder>  $orders
     * @return array{picks: array<string, string>, groups: array<string, list<string>>}
     */
    private function outcomes($orders): array
    {
        $connection = (string) config('picks.connection', 'sports_db');

        $pickIds = $orders->pluck('pick_id')->filter()->unique()->values()->all();
        $groupKeys = $orders->pluck('group_key')->filter()->unique()->values()->all();

        $picks = [];
        if ($pickIds !== []) {
            foreach (DB::connection($connection)->table('picks')
                ->whereIn('pick_id', $pickIds)
                ->get(['pick_id', 'outcome_wl', 'is_done']) as $row) {
                $picks[(string) $row->pick_id] = $this->normalise($row->outcome_wl, $row->is_done);
            }
        }

        $groups = [];
        if ($groupKeys !== []) {
            foreach (DB::connection($connection)->table('picks')
                ->whereIn('group_key', $groupKeys)
                ->get(['group_key', 'outcome_wl', 'is_done']) as $row) {
                $groups[(string) $row->group_key][] = $this->normalise($row->outcome_wl, $row->is_done);
            }
        }

        return ['picks' => $picks, 'groups' => $groups];
    }

    /**
     * 'capture', 'void', or null to leave the hold alone.
     *
     * @param  array{picks: array<string, string>, groups: array<string, list<string>>}  $outcomes
     */
    private function verdict(PicksOrder $order, array $outcomes): ?string
    {
        // A package is one ticket: every leg must win for the buyer to pay,
        // and a single losing leg settles the whole thing as a loss.
        if ($order->group_key !== null && $order->group_key !== '') {
            $legs = $outcomes['groups'][(string) $order->group_key] ?? [];

            if ($legs === []) {
                return null;
            }
            foreach ($legs as $leg) {
                if (in_array($leg, self::VOID_ON, true)) {
                    return 'void';
                }
            }
            foreach ($legs as $leg) {
                if (! in_array($leg, self::CAPTURE_ON, true)) {
                    return null; // still a pending leg
                }
            }

            return 'capture';
        }

        $outcome = $outcomes['picks'][(string) $order->pick_id] ?? '';

        if (in_array($outcome, self::CAPTURE_ON, true)) {
            return 'capture';
        }

        return in_array($outcome, self::VOID_ON, true) ? 'void' : null;
    }

    /**
     * @param  array{picks: array<string, string>, groups: array<string, list<string>>}  $outcomes
     */
    private function outcomeFor(PicksOrder $order, array $outcomes): string
    {
        if ($order->group_key !== null && $order->group_key !== '') {
            return implode(',', $outcomes['groups'][(string) $order->group_key] ?? []);
        }

        return $outcomes['picks'][(string) $order->pick_id] ?? '';
    }

    /**
     * Grading results arrive in more than one vocabulary.
     *
     * The experts database writes WIN / LOSS / PUSH / NO PLAY / PENDING. The
     * local fixture (database/manual/picks_fixture.sql) writes W / L / P. A
     * collector that only knew the long forms would quietly settle nothing
     * against the short ones, and PAW would stay free — which is exactly how
     * this was caught.
     *
     * "P" maps to PUSH, but only on a graded row. Ungraded it would mean
     * PENDING, and those differ by whether a card gets charged — see the
     * is_done gate below, which is what makes the distinction safe to draw.
     */
    private const SYNONYMS = [
        'W' => 'WIN',
        'L' => 'LOSS',
        'P' => 'PUSH',
        'N' => 'NO PLAY',
        'NOPLAY' => 'NO PLAY',
        'NO_PLAY' => 'NO PLAY',
    ];

    /**
     * The outcome of a row, or PENDING if grading has not finished with it.
     *
     * is_done is the authority, not outcome_wl. Grading in the Experts app
     * writes the two together (Admin.php, the grading_automation update), so a
     * row carrying an outcome while is_done is still N has NOT been graded —
     * it is mid-regrade or was edited by hand. The experts API agrees: its own
     * get_purchase_results endpoint filters on `p.is_done = 'Y'` before it
     * will call anything billable.
     *
     * This is not theoretical. The dev experts database today holds 4 such
     * rows — 2 WIN, 1 LOSS, 1 PUSH, all is_done = N. Reading outcome_wl alone
     * would have captured a real card against an ungraded WIN.
     *
     * The flag has two vocabularies as well: 'Y'/'N' upstream, 1/0 in the
     * local fixture.
     */
    private function normalise($value, $isDone = null): string
    {
        if (func_num_args() > 1 && ! $this->graded($isDone)) {
            return 'PENDING';
        }

        $raw = strtoupper(trim((string) $value));

        return self::SYNONYMS[$raw] ?? $raw;
    }

    private function graded($value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        return in_array(strtoupper(trim((string) $value)), ['Y', '1', 'YES', 'TRUE'], true);
    }

    /**
     * Results seen that this command does not act on, so an unfamiliar
     * vocabulary shows up in the output instead of looking like quiet success.
     *
     * @param  array{picks: array<string, string>, groups: array<string, list<string>>}  $outcomes
     * @return array<string, int>
     */
    private function unrecognised(array $outcomes): array
    {
        $known = array_merge(self::CAPTURE_ON, self::VOID_ON, ['PENDING', '']);
        $seen = [];

        foreach ($outcomes['picks'] as $value) {
            if (! in_array($value, $known, true)) {
                $seen[$value] = ($seen[$value] ?? 0) + 1;
            }
        }
        foreach ($outcomes['groups'] as $legs) {
            foreach ($legs as $value) {
                if (! in_array($value, $known, true)) {
                    $seen[$value] = ($seen[$value] ?? 0) + 1;
                }
            }
        }

        return $seen;
    }
}
