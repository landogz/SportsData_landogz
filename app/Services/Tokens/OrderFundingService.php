<?php

namespace App\Services\Tokens;

use App\Models\Picks\PicksOrder;
use App\Support\Tokens\TokenColour;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Writes down what each order was actually paid with, and reads back what
 * that means for the capper who sold it.
 *
 * The rule this exists to serve: a capper's cut comes from cash and green
 * only. Yellow and blue are playbucks — the house never received money for
 * them, so there is nothing to pass on. That cannot be worked out after the
 * fact from amount_cents alone, which is why the split is recorded per line
 * at the moment of sale rather than inferred later.
 */
class OrderFundingService
{
    /**
     * Stamp a spend plan's per-line allocation onto the orders it paid for.
     *
     * Plan lines carry the ref they were planned against; orders are matched
     * on the same field. A line with no matching order, or an order with no
     * matching line, is an error rather than something to skip quietly — a
     * silently unfunded order is one a capper is paid wrongly from.
     *
     * @param  iterable<PicksOrder>  $orders
     */
    public function recordPlan(iterable $orders, TokenSpendPlan $plan, string $matchBy = 'pick_id'): int
    {
        $byRef = [];
        foreach ($plan->lines() as $line) {
            $ref = (string) ($line['ref'] ?? '');
            if ($ref === '') {
                throw new RuntimeException('A spend plan line has no ref, so it cannot be matched to an order.');
            }

            $byRef[$ref] = $line;
        }

        $rows = [];
        foreach ($orders as $order) {
            $ref = (string) $order->{$matchBy};
            if (! isset($byRef[$ref])) {
                throw new RuntimeException("Order {$order->order_ref} has no line in the spend plan.");
            }

            $rows[] = [$order, $byRef[$ref]];
            unset($byRef[$ref]);
        }

        if ($byRef !== []) {
            throw new RuntimeException('The spend plan has lines with no matching order: '.implode(', ', array_keys($byRef)));
        }

        return DB::transaction(function () use ($rows) {
            $written = 0;

            foreach ($rows as [$order, $line]) {
                $tokens = $line['tokens'] ?? [];

                $order->fill([
                    'cash_cents' => (int) ($line['card_cents'] ?? 0),
                    'tokens_green' => (int) ($tokens[TokenColour::GREEN] ?? 0),
                    'tokens_yellow' => (int) ($tokens[TokenColour::YELLOW] ?? 0),
                    'tokens_blue' => (int) ($tokens[TokenColour::BLUE] ?? 0),
                ]);

                if (! $order->fundingReconciles()) {
                    throw new RuntimeException(sprintf(
                        'Funding for %s does not add up: %d recorded against %d charged.',
                        $order->order_ref,
                        $order->fundingTotalCents(),
                        (int) $order->amount_cents
                    ));
                }

                $order->save();
                $written++;
            }

            return $written;
        });
    }

    /**
     * Record an order that was paid for entirely with money.
     *
     * Every card sale is this. Without it such orders carry a zero funding
     * split, which reads as "no money came in" and would hand the capper
     * nothing for a sale that paid in full.
     *
     * @param  iterable<PicksOrder>  $orders
     */
    public function recordCashOnly(iterable $orders): int
    {
        return DB::transaction(function () use ($orders) {
            $written = 0;

            foreach ($orders as $order) {
                $order->fill([
                    'cash_cents' => (int) $order->amount_cents,
                    'tokens_green' => 0,
                    'tokens_yellow' => 0,
                    'tokens_blue' => 0,
                ])->save();

                $written++;
            }

            return $written;
        });
    }

    /**
     * What each capper's sales are worth, in cents, over a set of orders.
     *
     * Cash and green only, by the rule above. Returns ecapper_id => cents.
     * Orders with no capper recorded are grouped under '' so they are visible
     * rather than silently dropped — they are money nobody can be paid for.
     *
     * @param  array<string,mixed>  $filters  status, from, to
     * @return array<string,int>
     */
    public function basisByCapper(array $filters = []): array
    {
        $query = PicksOrder::query();

        if (! empty($filters['status'])) {
            $query->whereIn('status', (array) $filters['status']);
        }

        if (! empty($filters['from']) && ! empty($filters['to'])) {
            // whereBetween, not whereDate — see CLAUDE.md on hot paths.
            $query->whereBetween('created_at', [$filters['from'], $filters['to']]);
        }

        if (! empty($filters['ecapper_id'])) {
            $query->where('ecapper_id', $filters['ecapper_id']);
        }

        $rows = $query->get(['ecapper_id', 'cash_cents', 'tokens_green']);

        $out = [];
        foreach ($rows as $row) {
            $key = (string) ($row->ecapper_id ?? '');
            $out[$key] = ($out[$key] ?? 0) + $row->capperBasisCents();
        }

        arsort($out);

        return $out;
    }

    /**
     * Orders whose recorded funding no longer adds up to what was charged.
     *
     * @param  array<string,mixed>  $filters
     * @return array<int,PicksOrder>
     */
    public function mismatched(array $filters = []): array
    {
        $query = PicksOrder::query();

        if (! empty($filters['from']) && ! empty($filters['to'])) {
            $query->whereBetween('created_at', [$filters['from'], $filters['to']]);
        }

        $out = [];
        foreach ($query->get() as $order) {
            // Only rows that claim a funding split at all: a card sale from
            // before this was recorded is blank, not wrong.
            if ($order->cash_cents === 0 && ! $order->usedTokens()) {
                continue;
            }

            if (! $order->fundingReconciles()) {
                $out[] = $order;
            }
        }

        return $out;
    }
}
