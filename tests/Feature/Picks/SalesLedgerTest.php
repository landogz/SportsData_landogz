<?php

namespace Tests\Feature\Picks;

use App\Models\Picks\PicksOrder;
use App\Services\Picks\SalesLedgerService;

/**
 * Reading all three gates an order passes through.
 *
 * The rule the rest of this class exists to protect is the honest one: an
 * order written before the sale flag existed has no record either way, and it
 * must read as "unknown", never as "reported". A page that showed a confident
 * tick for a sale nobody recorded the answer to would recreate the original
 * bug in a nicer typeface — and worse, it would do it on the screen somebody
 * trusts to tell them the ledger is clean.
 */
class SalesLedgerTest extends PicksDatabaseTestCase
{
    private function ledger(): SalesLedgerService
    {
        return app(SalesLedgerService::class);
    }

    private function order(string $status, array $meta = [], array $overrides = []): PicksOrder
    {
        static $n = 0;
        $n++;

        return PicksOrder::create(array_merge([
            'order_ref' => 'SD-'.$n,
            'cart_ref' => 'CART-'.$n,
            'member_ref' => 'm-1',
            'pick_id' => 1700,
            'purchase_type' => 'PREPAID',
            'status' => $status,
            'amount_cents' => 2500,
            'currency' => 'USD',
            'gateway' => 'authorizenet',
            'gateway_transaction_id' => 'txn-'.$n,
            'channel' => 'card',
            'play' => 'Lakers -3.5',
            'bought_at' => now(),
            'meta' => $meta,
        ], $overrides));
    }

    // -----------------------------------------------------------------
    // The sale gate
    // -----------------------------------------------------------------

    public function test_a_reported_sale_reads_yes(): void
    {
        $order = $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => true]]);

        $this->assertSame('yes', $this->ledger()->gatesFor($order)['sale']);
    }

    public function test_an_unreported_sale_reads_no(): void
    {
        $order = $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => false]]);

        $this->assertSame('no', $this->ledger()->gatesFor($order)['sale']);
    }

    /** The honesty rule. No note is not the same as a good one. */
    public function test_a_sale_with_no_record_reads_unknown(): void
    {
        $order = $this->order(PicksOrder::STATUS_CAPTURED, ['delivery' => ['analysis' => 'x']]);

        $this->assertSame(
            'unknown',
            $this->ledger()->gatesFor($order)['sale'],
            'An order that predates the flag must never be shown as reported.'
        );
    }

    /** @dataProvider nonBillableStatuses */
    public function test_an_order_that_took_no_money_owes_no_report(string $status): void
    {
        // Showing these as "not reported" would bury the real ones in a list
        // nobody can act on, and filing a sale for them would invent revenue.
        $order = $this->order($status);

        $this->assertSame('n/a', $this->ledger()->gatesFor($order)['sale']);
    }

    public static function nonBillableStatuses(): array
    {
        return [
            'failed' => [PicksOrder::STATUS_FAILED],
            'pending' => [PicksOrder::STATUS_PENDING],
        ];
    }

    public function test_a_held_paw_sale_still_owes_a_report(): void
    {
        // The money is held, not taken, but the sale exists upstream as
        // PENDING and the capper report counts it.
        $order = $this->order(PicksOrder::STATUS_AUTHORIZED, [], ['purchase_type' => 'PAW']);

        $this->assertSame('unknown', $this->ledger()->gatesFor($order)['sale']);
    }

    // -----------------------------------------------------------------
    // The settlement gate
    // -----------------------------------------------------------------

    public function test_only_a_settled_paw_hold_owes_a_settlement(): void
    {
        $prepaid = $this->order(PicksOrder::STATUS_CAPTURED);
        $held = $this->order(PicksOrder::STATUS_AUTHORIZED, [], ['purchase_type' => 'PAW']);
        $settled = $this->order(
            PicksOrder::STATUS_CAPTURED,
            ['settled' => ['reported' => false]],
            ['purchase_type' => 'PAW']
        );

        $this->assertSame('n/a', $this->ledger()->gatesFor($prepaid)['settlement']);
        $this->assertSame('n/a', $this->ledger()->gatesFor($held)['settlement'], 'Nothing has settled yet.');
        $this->assertSame('no', $this->ledger()->gatesFor($settled)['settlement']);
    }

    public function test_a_voided_paw_hold_owes_a_settlement_too(): void
    {
        // A released hold is reported as VOID, which is how gross-less-void
        // becomes money actually collected.
        $order = $this->order(
            PicksOrder::STATUS_VOIDED,
            ['settled' => ['reported' => true]],
            ['purchase_type' => 'PAW']
        );

        $this->assertSame('yes', $this->ledger()->gatesFor($order)['settlement']);
    }

    // -----------------------------------------------------------------
    // The tiles
    // -----------------------------------------------------------------

    public function test_unreported_counts_only_the_ones_we_know_failed(): void
    {
        $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => false]]);
        $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => true]]);
        $this->order(PicksOrder::STATUS_CAPTURED, []);                       // unknown
        $this->order(PicksOrder::STATUS_FAILED, ['sale' => ['reported' => false]]); // took nothing

        $this->assertSame(1, $this->ledger()->summary()['unreported']);
    }

    public function test_gross_counts_only_money_that_moved_or_is_held(): void
    {
        $this->order(PicksOrder::STATUS_CAPTURED);    // 2500
        $this->order(PicksOrder::STATUS_AUTHORIZED);  // 2500 held
        $this->order(PicksOrder::STATUS_FAILED);      // nothing
        $this->order(PicksOrder::STATUS_PENDING);     // nothing yet

        $summary = $this->ledger()->summary();

        $this->assertSame(4, $summary['orders']);
        $this->assertSame(5000, $summary['gross_cents']);
    }

    public function test_at_risk_counts_only_pending_rows_that_reached_the_gateway(): void
    {
        $this->order(PicksOrder::STATUS_PENDING, [], ['charge_attempted_at' => now()]);
        $this->order(PicksOrder::STATUS_PENDING);
        $this->order(PicksOrder::STATUS_CAPTURED, [], ['charge_attempted_at' => now()]);

        $this->assertSame(1, $this->ledger()->summary()['at_risk']);
    }

    public function test_the_tiles_agree_with_the_filtered_rows(): void
    {
        // Computed from the same query, so a tile cannot contradict the table
        // underneath it.
        $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => false]]);
        $this->order(PicksOrder::STATUS_VOIDED, ['sale' => ['reported' => false]]);

        $filters = ['status' => PicksOrder::STATUS_CAPTURED];

        $this->assertSame(1, $this->ledger()->summary($filters)['unreported']);
        $this->assertCount(1, $this->ledger()->page($filters)->items());
    }

    // -----------------------------------------------------------------
    // Filters
    // -----------------------------------------------------------------

    public function test_the_needs_attention_filter_finds_unreported_sales(): void
    {
        $bad = $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => false]]);
        $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => true]]);

        $items = $this->ledger()->page(['reported' => 'no'])->items();

        $this->assertCount(1, $items);
        $this->assertSame($bad->order_ref, $items[0]->order_ref);
    }

    public function test_the_at_risk_filter_finds_possibly_charged_carts(): void
    {
        $risky = $this->order(PicksOrder::STATUS_PENDING, [], ['charge_attempted_at' => now()]);
        $this->order(PicksOrder::STATUS_PENDING);

        $items = $this->ledger()->page(['reported' => 'at_risk'])->items();

        $this->assertCount(1, $items);
        $this->assertSame($risky->order_ref, $items[0]->order_ref);
    }

    public function test_search_matches_the_references_support_would_be_given(): void
    {
        $order = $this->order(PicksOrder::STATUS_CAPTURED, [], [
            'order_ref' => 'SD-FINDME',
            'cart_ref' => 'CART-FINDME',
            'gateway_transaction_id' => 'txn-findme',
        ]);

        foreach (['SD-FINDME', 'CART-FINDME', 'txn-findme', 'Lakers'] as $term) {
            $items = $this->ledger()->page(['q' => $term])->items();
            $this->assertCount(1, $items, "Searching '{$term}' should find the order.");
            $this->assertSame($order->order_ref, $items[0]->order_ref);
        }
    }

    public function test_the_default_window_is_bounded(): void
    {
        // The table grows with every sale, and an unbounded scan is the habit
        // that caused the binlog incident.
        $old = $this->order(PicksOrder::STATUS_CAPTURED);
        $old->forceFill(['created_at' => now()->subDays(60)])->saveQuietly();

        $this->assertSame(0, $this->ledger()->summary()['orders']);
        $this->assertSame(1, $this->ledger()->summary(['days' => 90])['orders']);
        $this->assertSame(1, $this->ledger()->summary(['days' => 0])['orders'], 'All time means all time.');
    }

    // -----------------------------------------------------------------
    // Stored here versus actually sent
    // -----------------------------------------------------------------

    /**
     * The bug this state exists to kill.
     *
     * With PICKS_PURCHASE_API_ACTIVE off — which is how production runs today
     * — recordPurchase stores the sale locally and answers SUCCESS. A bare
     * reported:true then claims the Experts app was told, for every sale, and
     * the page fills with green ticks for sales nobody upstream has seen.
     */
    public function test_a_sale_stored_locally_does_not_read_as_reported(): void
    {
        $order = $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => [
            'reported' => true,
            'mode' => 'local',
            'report_message' => 'Purchase recorded locally (upstream reporting off).',
        ]]);

        $this->assertSame(
            'local',
            $this->ledger()->gatesFor($order)['sale'],
            'Success with reporting off means stored, not reported.'
        );
    }

    public function test_a_sale_actually_sent_reads_yes(): void
    {
        $order = $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => [
            'reported' => true,
            'mode' => 'upstream',
        ]]);

        $this->assertSame('yes', $this->ledger()->gatesFor($order)['sale']);
    }

    public function test_local_only_is_counted_apart_from_the_failures(): void
    {
        // Mixing them would hide the real failures behind a number that is
        // just "every sale so far".
        $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => true, 'mode' => 'local']]);
        $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => true, 'mode' => 'local']]);
        $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => false, 'mode' => 'upstream']]);
        $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => true, 'mode' => 'upstream']]);

        $summary = $this->ledger()->summary();

        $this->assertSame(2, $summary['local_only']);
        $this->assertSame(1, $summary['unreported']);
    }

    public function test_the_local_filter_finds_them(): void
    {
        $local = $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => true, 'mode' => 'local']]);
        $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => true, 'mode' => 'upstream']]);

        $items = $this->ledger()->page(['reported' => 'local'])->items();

        $this->assertCount(1, $items);
        $this->assertSame($local->order_ref, $items[0]->order_ref);
    }

    public function test_a_local_sale_that_took_no_money_still_owes_nothing(): void
    {
        $order = $this->order(PicksOrder::STATUS_FAILED, ['sale' => ['reported' => true, 'mode' => 'local']]);

        $this->assertSame('n/a', $this->ledger()->gatesFor($order)['sale']);
    }
}
