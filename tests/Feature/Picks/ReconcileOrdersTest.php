<?php

namespace Tests\Feature\Picks;

use App\Models\Picks\PicksOrder;
use Illuminate\Support\Facades\Artisan;

/**
 * Finding the checkouts that never finished.
 *
 * `pending` was written in one place and read in none, so a cart that was
 * charged and never recorded left a buyer who had paid and received nothing,
 * and no part of the application would ever mention it. The webhook cannot
 * help: it matches on gateway_transaction_id, the field the dead request never
 * wrote.
 *
 * The command's whole job is a judgement it must get right in both directions.
 * Calling a charged cart "abandoned" would close out a real debt to a real
 * person; calling an abandoned cart "at risk" would send someone hunting
 * through the portal for a charge that never happened. charge_attempted_at is
 * the only thing that separates them, so most of these tests are about
 * respecting it.
 */
class ReconcileOrdersTest extends PicksDatabaseTestCase
{
    private string $output = '';

    /** A pending row, $age minutes old, that either did or did not reach the gateway. */
    private function pending(string $ref, int $age, bool $reachedGateway, array $overrides = []): PicksOrder
    {
        $at = now()->subMinutes($age);

        $order = PicksOrder::create(array_merge([
            'order_ref' => $ref,
            'cart_ref' => 'CART-'.$ref,
            'member_ref' => 'm-1',
            'pick_id' => 1,
            'purchase_type' => 'PREPAID',
            'status' => PicksOrder::STATUS_PENDING,
            'amount_cents' => 2500,
            // A card-only order, which is what 'channel' => 'card' means here:
            // the gateway was asked for the whole price. The report shows
            // cash_cents, because that is the figure that will match the
            // portal - a part-token cart's list price never appears there.
            'cash_cents' => 2500,
            'currency' => 'USD',
            'gateway' => 'authorizenet',
            'channel' => 'card',
            'bought_at' => (string) $at,
            'charge_attempted_at' => $reachedGateway ? $at : null,
            'meta' => [],
        ], $overrides));

        // created_at is what the lookback window filters on, and Eloquent has
        // just stamped it to now().
        $order->forceFill(['created_at' => $at, 'updated_at' => $at])->saveQuietly();

        return $order->fresh();
    }

    private function reconcile(array $options = []): int
    {
        $code = Artisan::call('picks:reconcile-orders', $options);
        $this->output = Artisan::output();

        return $code;
    }

    // -----------------------------------------------------------------
    // The judgement
    // -----------------------------------------------------------------

    /**
     * The case that was invisible. The gateway was reached and the answer was
     * never recorded, so the card may well have been charged.
     */
    public function test_a_cart_that_reached_the_gateway_is_reported_as_at_risk(): void
    {
        $order = $this->pending('SD-1', 60, true);

        $this->assertSame(1, $this->reconcile(), 'Money may be unaccounted for; the run must not look clean.');

        $this->assertStringContainsString('MAY have been charged', $this->output);
        // cart_ref is the portal's invoiceNumber, so it has to be printed.
        $this->assertStringContainsString('CART-SD-1', $this->output);
        $this->assertStringContainsString('$25.00', $this->output);

        // Reporting only. Its real state is whatever the portal says.
        $this->assertSame(PicksOrder::STATUS_PENDING, $order->fresh()->status);
    }

    public function test_a_cart_that_never_reached_the_gateway_is_only_litter(): void
    {
        $order = $this->pending('SD-2', 60, false);

        $this->assertSame(0, $this->reconcile(), 'Nothing was charged, so this is not a failure.');

        $this->assertStringContainsString('never reached the gateway', $this->output);
        $this->assertStringNotContainsString('MAY have been charged', $this->output);
        $this->assertSame(PicksOrder::STATUS_PENDING, $order->fresh()->status);
    }

    /**
     * The one that would do real harm if it were wrong: --abandon must never
     * close out a cart that may have taken money.
     */
    public function test_abandon_never_touches_a_cart_that_reached_the_gateway(): void
    {
        $atRisk = $this->pending('SD-1', 60, true);
        $litter = $this->pending('SD-2', 60, false);

        $this->assertSame(1, $this->reconcile(['--abandon' => true]));

        $this->assertSame(
            PicksOrder::STATUS_PENDING,
            $atRisk->fresh()->status,
            'A possibly-charged cart must stay pending until a person checks the portal.'
        );
        $this->assertSame(PicksOrder::STATUS_FAILED, $litter->fresh()->status);
        $this->assertStringContainsString('abandoned before payment', (string) $litter->fresh()->gateway_message);
    }

    public function test_abandon_writes_nothing_unless_asked(): void
    {
        $litter = $this->pending('SD-2', 60, false);

        $this->reconcile();

        $this->assertSame(PicksOrder::STATUS_PENDING, $litter->fresh()->status);
        $this->assertStringContainsString('--abandon', $this->output);
    }

    // -----------------------------------------------------------------
    // What it must not pick up
    // -----------------------------------------------------------------

    public function test_a_checkout_still_in_flight_is_left_alone(): void
    {
        // An Accept.js token lives about 15 minutes, so a two-minute-old
        // pending row may be mid-charge right now. Reporting it would send
        // someone to the portal while the buyer is still typing.
        $order = $this->pending('SD-1', 2, true);

        $this->assertSame(0, $this->reconcile());

        $this->assertStringContainsString('no unfinished checkouts', $this->output);
        $this->assertSame(PicksOrder::STATUS_PENDING, $order->fresh()->status);
    }

    public function test_the_window_is_configurable(): void
    {
        $order = $this->pending('SD-1', 5, true);

        $this->assertSame(0, $this->reconcile(['--minutes' => 15]));
        $this->assertSame(1, $this->reconcile(['--minutes' => 2]));
        $this->assertStringContainsString('CART-SD-1', $this->output);
    }

    /** @dataProvider finishedStatuses */
    public function test_a_finished_order_is_never_reconciled(string $status): void
    {
        // These all reached the gateway and recorded an answer. Only pending
        // means unfinished.
        $order = $this->pending('SD-1', 60, true);
        $order->update(['status' => $status]);

        $this->assertSame(0, $this->reconcile(['--abandon' => true]));

        $this->assertSame($status, $order->fresh()->status);
        $this->assertStringContainsString('no unfinished checkouts', $this->output);
    }

    public static function finishedStatuses(): array
    {
        return [
            'authorized' => [PicksOrder::STATUS_AUTHORIZED],
            'captured' => [PicksOrder::STATUS_CAPTURED],
            'voided' => [PicksOrder::STATUS_VOIDED],
            'refunded' => [PicksOrder::STATUS_REFUNDED],
            'failed' => [PicksOrder::STATUS_FAILED],
        ];
    }

    public function test_the_lookback_is_bounded(): void
    {
        // Same reasoning as every other scheduled command here: bound the
        // scope to rows that can still be acted on.
        $this->pending('SD-OLD', 60 * 24 * 90, true);

        $this->assertSame(0, $this->reconcile(['--days' => 30]));
        $this->assertSame(1, $this->reconcile(['--days' => 120]));
    }

    // -----------------------------------------------------------------
    // One cart is one charge
    // -----------------------------------------------------------------

    public function test_a_multi_pick_cart_is_reported_as_a_single_charge(): void
    {
        // Three picks in one cart is one card charge. Listing three rows would
        // read as three charges to go looking for.
        $at = now()->subHour();
        foreach (['A', 'B', 'C'] as $i => $suffix) {
            $this->pending('SD-'.$suffix, 60, true, [
                'cart_ref' => 'CART-ONE',
                'pick_id' => 100 + $i,
                'amount_cents' => 1000,
                'cash_cents' => 1000,
            ]);
        }

        $this->assertSame(1, $this->reconcile());

        $this->assertSame(1, substr_count($this->output, 'CART-ONE'));
        // The total, not one line's amount.
        $this->assertStringContainsString('$30.00', $this->output);
        $this->assertStringContainsString('3 pick(s)', $this->output);
    }

    public function test_nothing_stranded_is_a_clean_exit(): void
    {
        $this->assertSame(0, $this->reconcile());
        $this->assertStringContainsString('at risk 0 / abandoned 0', $this->output);
    }

    public function test_both_kinds_are_counted_separately(): void
    {
        $this->pending('SD-1', 60, true);
        $this->pending('SD-2', 60, false);
        $this->pending('SD-3', 60, false);

        $this->assertSame(1, $this->reconcile(['--abandon' => true]));
        $this->assertStringContainsString('at risk 1 / abandoned 2 / marked 2', $this->output);
    }
}
