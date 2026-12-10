<?php

namespace App\Services\Picks;

use App\Models\Picks\PicksOrder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * Every card sale, and whether anyone downstream knows about it.
 *
 * An order passes three gates, and until now only the first was visible
 * anywhere in the application:
 *
 *   1. the gateway      did the money move?            status
 *   2. the sale report   does the capper report know?   meta.sale.reported
 *   3. the settlement    for PAW, was the outcome sent? meta.settled.reported
 *
 * Gates 2 and 3 are what capper commission is computed from, and a failure at
 * either is invisible to the buyer and to us — the purchase looks perfect from
 * the storefront while the capper is quietly owed money. This is the one place
 * all three can be read together.
 *
 * On "unknown": an order written before the sale flag existed has no
 * meta.sale at all. That is reported as unknown, never as reported. Showing a
 * confident tick for a sale nobody recorded the answer to would recreate, in a
 * nicer typeface, the exact problem this page was built to end.
 */
class SalesLedgerService
{
    /** Statuses where money moved or is held, so a sale report is owed. */
    public const BILLABLE = [
        PicksOrder::STATUS_AUTHORIZED,
        PicksOrder::STATUS_CAPTURED,
        PicksOrder::STATUS_VOIDED,
        PicksOrder::STATUS_REFUNDED,
    ];

    public const REPORTED_YES = 'yes';

    public const REPORTED_NO = 'no';

    public const REPORTED_UNKNOWN = 'unknown';

    /**
     * Stored here and never sent.
     *
     * With PICKS_PURCHASE_API_ACTIVE off — which is how production runs today
     * — recordPurchase writes the sale locally and answers success. Nothing is
     * broken, but the Experts app has not been told, so this must not read as
     * reported. Every one of these still needs sending once reporting is
     * switched on.
     */
    public const REPORTED_LOCAL = 'local';

    /** Nothing is owed — the payment never succeeded. */
    public const REPORTED_NA = 'n/a';

    /**
     * @param  array<string, mixed>  $filters
     */
    public function page(array $filters = [], int $perPage = 50): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Headline counts for the same filters.
     *
     * Deliberately computed from the same query the table uses, so the tiles
     * can never disagree with the rows underneath them.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, int>
     */
    public function summary(array $filters = []): array
    {
        $base = $this->query($filters);

        return [
            'orders' => (clone $base)->count(),
            // Only money that actually moved or is held.
            'gross_cents' => (int) (clone $base)->whereIn('status', self::BILLABLE)->sum('amount_cents'),
            'unreported' => (clone $base)->where($this->unreportedSale())->count(),
            // Stored here, never sent. Not a failure, but still owed upstream.
            'local_only' => (clone $base)->where($this->localOnlySale())->count(),
            'unsettled' => (clone $base)->where($this->unreportedSettlement())->count(),
            'at_risk' => (clone $base)
                ->where('status', PicksOrder::STATUS_PENDING)
                ->whereNotNull('charge_attempted_at')
                ->count(),
        ];
    }

    /**
     * One row's three gates, as strings a template can print.
     *
     * @return array{sale: string, settlement: string}
     */
    public function gatesFor(PicksOrder $order): array
    {
        $billable = in_array($order->status, self::BILLABLE, true);
        $sale = data_get($order->meta, 'sale.reported');

        return [
            'sale' => match (true) {
                ! $billable => self::REPORTED_NA,
                // Recorded locally only. Success, but upstream has not heard.
                $sale === true && data_get($order->meta, 'sale.mode') === 'local' => self::REPORTED_LOCAL,
                $sale === true => self::REPORTED_YES,
                $sale === false => self::REPORTED_NO,
                // No note at all: predates the flag. Not the same as reported.
                default => self::REPORTED_UNKNOWN,
            },
            'settlement' => $this->settlementGate($order),
        ];
    }

    /** Only a settled PAW hold owes a settlement report. */
    private function settlementGate(PicksOrder $order): string
    {
        $settled = in_array($order->status, [
            PicksOrder::STATUS_CAPTURED,
            PicksOrder::STATUS_VOIDED,
        ], true);

        if ($order->purchase_type !== 'PAW' || ! $settled) {
            return self::REPORTED_NA;
        }

        return match (data_get($order->meta, 'settled.reported')) {
            true => self::REPORTED_YES,
            false => self::REPORTED_NO,
            default => self::REPORTED_UNKNOWN,
        };
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function query(array $filters): Builder
    {
        $query = PicksOrder::query();

        // Bounded by default. The table grows with every sale and an unbounded
        // scan is the habit that caused the binlog incident.
        $days = (int) ($filters['days'] ?? 30);
        if ($days > 0) {
            $query->where('created_at', '>=', now()->subDays($days));
        }

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['purchase_type'])) {
            $query->where('purchase_type', strtoupper((string) $filters['purchase_type']));
        }

        match ($filters['reported'] ?? '') {
            'no' => $query->where($this->unreportedSale()),
            'local' => $query->where($this->localOnlySale()),
            'unsettled' => $query->where($this->unreportedSettlement()),
            'at_risk' => $query
                ->where('status', PicksOrder::STATUS_PENDING)
                ->whereNotNull('charge_attempted_at'),
            default => null,
        };

        if (! empty($filters['q'])) {
            $term = trim((string) $filters['q']);
            $query->where(function (Builder $q) use ($term): void {
                $q->where('order_ref', 'like' , '%'.$term.'%')
                    ->orWhere('cart_ref', 'like', '%'.$term.'%')
                    ->orWhere('member_ref', 'like', '%'.$term.'%')
                    ->orWhere('gateway_transaction_id', 'like', '%'.$term.'%')
                    ->orWhere('play', 'like', '%'.$term.'%');
            });
        }

        return $query;
    }

    /**
     * A sale that owed a report and did not get one.
     *
     * Only false counts, never missing: a missing note means the order
     * predates the flag, and claiming those are unreported would bury the real
     * ones in a list nobody can act on.
     */
    private function unreportedSale(): callable
    {
        return fn (Builder $q) => $q
            ->whereIn('status', self::BILLABLE)
            ->where('meta->sale->reported', false);
    }

    /**
     * A sale that succeeded locally and was never sent.
     *
     * Kept separate from the failures on purpose. These are not broken — with
     * reporting off there was nothing to send — but they are owed upstream,
     * and mixing them into the failure count would hide the real ones behind
     * a number that is simply "every sale so far".
     */
    private function localOnlySale(): callable
    {
        return fn (Builder $q) => $q
            ->whereIn('status', self::BILLABLE)
            ->where('meta->sale->mode', 'local');
    }

    private function unreportedSettlement(): callable
    {
        return fn (Builder $q) => $q
            ->where('purchase_type', 'PAW')
            ->whereIn('status', [PicksOrder::STATUS_CAPTURED, PicksOrder::STATUS_VOIDED])
            ->where('meta->settled->reported', false);
    }
}
