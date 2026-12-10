<?php

namespace App\Console\Commands;

use App\Models\Picks\PicksOrder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Find checkouts that never finished, and say which ones took money.
 *
 * CheckoutService writes its rows `pending`, charges the cart once, then
 * records the answer against every row. If the process dies in the middle of
 * that — a timeout, a deploy, a fatal — the rows stay `pending`. Since
 * `pending` entitles the buyer to nothing, a cart that was charged and not
 * recorded leaves someone who has paid and received no picks, and until this
 * command existed nothing in the application ever read that status. It was
 * written in one place and selected in none.
 *
 * The Authorize.Net webhook cannot rescue those rows either. It finds orders by
 * gateway_transaction_id, which is the very field the dead request never got to
 * write, so the notification arrives, matches nothing, and is logged as an
 * unknown transaction.
 *
 * What this command does NOT do is guess whether money moved. It cannot: the
 * gateway wrapper has charge, capture and void, and no way to look a
 * transaction up. Instead it reads charge_attempted_at, stamped immediately
 * before the charge request, and splits the stranded rows in two:
 *
 *   abandoned   no charge_attempted_at. The request died before the gateway
 *               was reached, so no money was asked for. Litter. --abandon
 *               marks these failed so they stop being listed.
 *
 *   at risk     charge_attempted_at is set. The gateway WAS reached and we
 *               never recorded its answer, so the card may well have been
 *               charged. These need a person and the Authorize.Net portal.
 *
 * For each at-risk cart it prints cart_ref, which is the invoiceNumber sent to
 * Authorize.Net — 17 characters, so it is not truncated by their 20-character
 * limit and can be searched for directly in the portal.
 *
 *     php artisan picks:reconcile-orders
 *     php artisan picks:reconcile-orders --abandon
 *
 * Exits non-zero while anything is at risk, so a scheduled run is noticed.
 * Safe to schedule: it writes nothing without --abandon, and --abandon only
 * ever touches rows that provably never reached the gateway.
 */
class ReconcileOrders extends Command
{
    protected $signature = 'picks:reconcile-orders
        {--minutes=15 : How old a pending row must be before it counts as stranded}
        {--days=30 : How far back to look}
        {--limit=500 : Most rows to report in one run}
        {--abandon : Mark the provably-uncharged rows failed}';

    protected $description = 'Find checkouts that never finished, and flag the ones that may have taken money.';

    public function handle(): int
    {
        // Anything younger than this could still be in flight. An Accept.js
        // token expires in about 15 minutes, which is the longest a checkout
        // can legitimately be mid-charge.
        $minutes = max(1, (int) $this->option('minutes'));
        $cutoff = now()->subMinutes($minutes);
        $since = now()->subDays(max(1, (int) $this->option('days')));
        $limit = max(1, (int) $this->option('limit'));

        $stranded = PicksOrder::query()
            ->where('status', PicksOrder::STATUS_PENDING)
            ->whereBetween('created_at', [$since, $cutoff])
            ->orderBy('created_at')
            ->limit($limit)
            ->get();

        if ($stranded->isEmpty()) {
            $this->info('at risk 0 / abandoned 0 — no unfinished checkouts.');

            return self::SUCCESS;
        }

        // Split on the one fact that distinguishes them.
        [$atRisk, $abandoned] = $stranded->partition(
            fn (PicksOrder $o): bool => $o->charge_attempted_at !== null
        );

        $marked = 0;

        if ($atRisk->isNotEmpty()) {
            $this->warn(sprintf(
                '  %d order(s) reached the gateway and were never recorded. The card MAY have been charged.',
                $atRisk->count()
            ));
            $this->line('  Look each cart_ref up as the invoice number in the Authorize.Net portal.');
            $this->newLine();

            // Grouped by cart, because one cart is one charge however many
            // picks it covered. Reporting three rows would read as three
            // charges to look for.
            foreach ($atRisk->groupBy('cart_ref') as $cartRef => $rows) {
                $this->line(sprintf(
                    '  cart %s  %s  %d pick(s)  member %s  attempted %s',
                    $cartRef !== '' ? $cartRef : '(none)',
                    $this->money($rows->sum('amount_cents')),
                    $rows->count(),
                    (string) $rows->first()->member_ref,
                    (string) $rows->first()->charge_attempted_at
                ));

                Log::error('picks.order_unreconciled', [
                    'cart_ref' => $cartRef,
                    'orders' => $rows->pluck('order_ref')->all(),
                    'amount_cents' => $rows->sum('amount_cents'),
                    'member_ref' => (string) $rows->first()->member_ref,
                    'charge_attempted_at' => (string) $rows->first()->charge_attempted_at,
                ]);
            }

            $this->newLine();
            $this->line('  If the portal shows a charge: the buyer has paid and has nothing.');
            $this->line('  If it shows none: mark the cart failed by hand, nothing was taken.');
        }

        if ($abandoned->isNotEmpty()) {
            $this->newLine();
            $this->line(sprintf(
                '  %d order(s) never reached the gateway — no money was asked for.',
                $abandoned->count()
            ));

            if ($this->option('abandon')) {
                foreach ($abandoned as $order) {
                    // Only ever these rows. charge_attempted_at is null, so the
                    // charge provably never happened and there is nothing to
                    // lose by closing them out.
                    $order->update([
                        'status' => PicksOrder::STATUS_FAILED,
                        'gateway_message' => 'Checkout abandoned before payment.',
                    ]);
                    $marked++;
                }

                $this->line(sprintf('  marked %d failed.', $marked));
            } else {
                $this->line('  Re-run with --abandon to mark them failed.');
            }
        }

        $this->newLine();
        $this->info(sprintf(
            'at risk %d / abandoned %d / marked %d',
            $atRisk->count(),
            $abandoned->count(),
            $marked
        ));

        // Non-zero while money may be unaccounted for. Abandoned rows alone are
        // not a problem and must not make a scheduled run look broken.
        return $atRisk->isNotEmpty() ? self::FAILURE : self::SUCCESS;
    }

    private function money(int $cents): string
    {
        return '$'.number_format($cents / 100, 2);
    }
}
