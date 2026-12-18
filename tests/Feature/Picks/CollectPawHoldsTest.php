<?php

namespace Tests\Feature\Picks;

use App\Models\Picks\PicksOrder;
use App\Services\Payments\AuthorizeNetGateway;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;
use Mockery;

/**
 * The command that decides whether a card is charged.
 *
 * Marc's rule is that a Pay After Win buyer pays when the pick wins and not
 * otherwise. Checkout only places a hold; this is the one place that hold
 * becomes money, or stops being anything. Every assertion here is about
 * somebody's card.
 *
 * The case worth the most attention is the one that does nothing: an
 * ungraded row. The experts dev database held four rows carrying an outcome
 * while is_done was still 'N', two of them WIN. Reading the outcome alone
 * would have captured those.
 */
class CollectPawHoldsTest extends PicksDatabaseTestCase
{
    /** @var array<int, array{op: string, txn: string}> */
    private array $calls = [];

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** A gateway that is switched off, as it is while payments are not live. */
    private function gatewayOff(): AuthorizeNetGateway
    {
        $gateway = Mockery::mock(AuthorizeNetGateway::class);
        $gateway->shouldReceive('isReady')->andReturn(false);
        $gateway->shouldNotReceive('capture');
        $gateway->shouldNotReceive('void');

        $this->app->instance(AuthorizeNetGateway::class, $gateway);

        return $gateway;
    }

    /**
     * A gateway that records what it was asked to do and always succeeds.
     * The question under test is what the collector decides, not how
     * Authorize.Net answers.
     */
    private function gateway(): AuthorizeNetGateway
    {
        $gateway = Mockery::mock(AuthorizeNetGateway::class);
        $gateway->shouldReceive('isReady')->andReturn(true);

        foreach (['capture', 'void'] as $op) {
            $gateway->shouldReceive($op)
                ->andReturnUsing(function (string $txn) use ($op) {
                    $this->calls[] = ['op' => $op, 'txn' => $txn];

                    return [
                        'ok' => true,
                        'status' => 'approved',
                        'transaction_id' => $txn,
                        'message' => 'ok',
                    ];
                });
        }

        $this->app->instance(AuthorizeNetGateway::class, $gateway);

        return $gateway;
    }

    /**
     * Turn upstream reporting on and decide what it answers.
     *
     * Left off, settlePurchase() returns success without sending anything —
     * correct behaviour, but it makes a test asserting "reported" pass
     * whether or not reporting works. So these drive the real signed-POST
     * path and fake only the far end.
     */
    private function upstream(int $status): void
    {
        config(['picks.purchase_api_active' => true]);
        config(['picks.sdxperts_api_base' => 'https://experts.test']);
        config(['picks.storefront_signing_secret' => str_repeat('a', 64)]);

        Http::fake(['*settle_purchase*' => Http::response(
            $status < 300 ? ['status' => true, 'message' => 'reported'] : ['message' => 'upstream down'],
            $status
        )]);
    }

    private function hold(string $ref, int $pickId = null, string $groupKey = null): PicksOrder
    {
        return PicksOrder::create([
            'order_ref' => $ref,
            'cart_ref' => 'CART-'.$ref,
            'member_ref' => 'm-1',
            'pick_id' => $pickId,
            'group_key' => $groupKey,
            'purchase_type' => 'PAW',
            'status' => PicksOrder::STATUS_AUTHORIZED,
            'amount_cents' => 2500,
            'currency' => 'USD',
            'gateway' => 'authorizenet',
            'gateway_transaction_id' => 'txn-'.$ref,
            'channel' => 'card',
            'bought_at' => now(),
            'meta' => [],
        ]);
    }

    private function collect(array $options = []): int
    {
        $this->gateway();

        return $this->artisan('picks:collect-paw', $options)->run();
    }

    private function ops(): array
    {
        return array_map(fn ($c) => $c['op'], $this->calls);
    }

    // -----------------------------------------------------------------
    // The money decision
    // -----------------------------------------------------------------

    public function test_a_win_captures_the_hold(): void
    {
        $this->grade(1, 'WIN');
        $order = $this->hold('SD-1', 1);

        $this->collect();

        $this->assertSame(['capture'], $this->ops());
        $this->assertSame(PicksOrder::STATUS_CAPTURED, $order->fresh()->status);
    }

    /** @dataProvider releasingResults */
    public function test_anything_that_is_not_a_win_releases_the_hold(string $outcome): void
    {
        $this->grade(1, $outcome);
        $order = $this->hold('SD-1', 1);

        $this->collect();

        $this->assertSame(['void'], $this->ops(), "{$outcome} must release the hold, not charge it.");
        $this->assertSame(PicksOrder::STATUS_VOIDED, $order->fresh()->status);
    }

    public static function releasingResults(): array
    {
        return [
            'loss' => ['LOSS'],
            'push' => ['PUSH'],
            'no play' => ['NO PLAY'],
            'short loss' => ['L'],
            'short push' => ['P'],
        ];
    }

    public function test_the_short_vocabulary_captures_a_win_too(): void
    {
        // The fixture writes W/L/P. A collector that knew only the long form
        // would settle nothing here, and PAW by card would be free.
        $this->grade(1, 'W');
        $order = $this->hold('SD-1', 1);

        $this->collect();

        $this->assertSame(['capture'], $this->ops());
        $this->assertSame(PicksOrder::STATUS_CAPTURED, $order->fresh()->status);
    }

    // -----------------------------------------------------------------
    // The is_done gate
    // -----------------------------------------------------------------

    /**
     * The regression that matters most. A row says WIN but nothing has
     * graded it. Before the gate this captured a real card.
     */
    public function test_an_ungraded_win_is_left_alone(): void
    {
        $this->grade(1, 'WIN', 'N');
        $order = $this->hold('SD-1', 1);

        $this->collect();

        $this->assertSame([], $this->calls, 'Nothing may reach the gateway for an ungraded row.');
        $this->assertSame(PicksOrder::STATUS_AUTHORIZED, $order->fresh()->status);
    }

    public function test_an_ungraded_loss_is_also_left_alone(): void
    {
        // Voiding early is not harmless either: it hands over a pick for
        // free on a play that might still win.
        $this->grade(1, 'LOSS', 'N');
        $order = $this->hold('SD-1', 1);

        $this->collect();

        $this->assertSame([], $this->calls);
        $this->assertSame(PicksOrder::STATUS_AUTHORIZED, $order->fresh()->status);
    }

    public function test_a_pick_with_no_grading_row_at_all_waits(): void
    {
        $order = $this->hold('SD-1', 999);

        $this->collect();

        $this->assertSame([], $this->calls);
        $this->assertSame(PicksOrder::STATUS_AUTHORIZED, $order->fresh()->status);
    }

    // -----------------------------------------------------------------
    // Packages are one ticket
    // -----------------------------------------------------------------

    public function test_a_package_captures_only_when_every_leg_wins(): void
    {
        $this->grade(10, 'WIN', 'Y', 'PKG-1');
        $this->grade(11, 'WIN', 'Y', 'PKG-1');
        $this->grade(12, 'WIN', 'Y', 'PKG-1');
        $order = $this->hold('SD-PKG', null, 'PKG-1');

        $this->collect();

        $this->assertSame(['capture'], $this->ops());
        $this->assertSame(PicksOrder::STATUS_CAPTURED, $order->fresh()->status);
    }

    public function test_one_losing_leg_voids_the_whole_package(): void
    {
        $this->grade(10, 'WIN', 'Y', 'PKG-1');
        $this->grade(11, 'LOSS', 'Y', 'PKG-1');
        $this->grade(12, 'WIN', 'Y', 'PKG-1');
        $order = $this->hold('SD-PKG', null, 'PKG-1');

        $this->collect();

        $this->assertSame(['void'], $this->ops());
        $this->assertSame(PicksOrder::STATUS_VOIDED, $order->fresh()->status);
    }

    public function test_a_package_with_one_ungraded_leg_waits(): void
    {
        // Two wins and an unknown is not a win. Capturing here would charge
        // for a ticket that can still lose.
        $this->grade(10, 'WIN', 'Y', 'PKG-1');
        $this->grade(11, 'WIN', 'Y', 'PKG-1');
        $this->grade(12, 'WIN', 'N', 'PKG-1');
        $order = $this->hold('SD-PKG', null, 'PKG-1');

        $this->collect();

        $this->assertSame([], $this->calls);
        $this->assertSame(PicksOrder::STATUS_AUTHORIZED, $order->fresh()->status);
    }

    // -----------------------------------------------------------------
    // What it refuses to touch
    // -----------------------------------------------------------------

    public function test_a_dry_run_decides_without_touching_the_gateway(): void
    {
        $this->grade(1, 'WIN');
        $order = $this->hold('SD-1', 1);

        $this->collect(['--dry-run' => true]);

        $this->assertSame([], $this->calls);
        $this->assertSame(PicksOrder::STATUS_AUTHORIZED, $order->fresh()->status);
    }

    public function test_an_already_settled_order_is_never_touched_again(): void
    {
        $this->grade(1, 'WIN');
        $order = $this->hold('SD-1', 1);
        $order->update(['status' => PicksOrder::STATUS_CAPTURED]);

        $this->collect();

        $this->assertSame([], $this->calls, 'A captured order must not be captured twice.');
    }

    public function test_a_prepaid_order_is_not_a_hold(): void
    {
        // Prepaid was charged at checkout. There is nothing here to capture.
        $this->grade(1, 'WIN');
        $order = $this->hold('SD-1', 1);
        $order->update(['purchase_type' => 'PREPAID']);

        $this->collect();

        $this->assertSame([], $this->calls);
    }

    public function test_a_hold_with_no_transaction_is_skipped(): void
    {
        $this->grade(1, 'WIN');
        $order = $this->hold('SD-1', 1);
        $order->update(['gateway_transaction_id' => null]);

        $this->collect();

        $this->assertSame([], $this->calls, 'There is no transaction to capture.');
    }

    // -----------------------------------------------------------------
    // Reporting is downstream of the money, never the other way round
    // -----------------------------------------------------------------

    public function test_a_reporting_failure_does_not_undo_the_capture(): void
    {
        $this->grade(1, 'WIN');
        $order = $this->hold('SD-1', 1);

        $this->gateway();
        $this->upstream(500);

        $this->artisan('picks:collect-paw')->run();

        $fresh = $order->fresh();

        // The money moved. An outage in the ledger must not pretend it did not.
        $this->assertSame(['capture'], $this->ops());
        $this->assertSame(PicksOrder::STATUS_CAPTURED, $fresh->status);

        // And it has to be findable afterwards, or capper share is silently
        // short with nothing to replay.
        $this->assertFalse(data_get($fresh->meta, 'settled.reported'));
    }

    public function test_a_successful_report_is_recorded_as_reported(): void
    {
        $this->grade(1, 'WIN');
        $order = $this->hold('SD-1', 1);
        $this->upstream(200);

        $this->collect();

        $this->assertTrue(data_get($order->fresh()->meta, 'settled.reported'));
        Http::assertSent(fn ($r) => str_contains($r->url(), 'settle_purchase'));
    }

    // -----------------------------------------------------------------
    // Quiet when there is nothing to do
    //
    // Raised by Eric, 2026-12-18: with the gateway off the scheduler logged
    // a failure every 15 minutes, with no holds in the system. A monitor
    // that cries wolf four times an hour is one nobody reads by the time it
    // matters.
    // -----------------------------------------------------------------

    public function test_no_gateway_and_no_holds_exits_cleanly(): void
    {
        $this->gatewayOff();

        $code = Artisan::call('picks:collect-paw');

        $this->assertSame(
            0,
            $code,
            'With no holds there is nothing the missing gateway could have done.'
        );
        $this->assertStringContainsString('no holds to settle', Artisan::output());
    }

    public function test_no_gateway_with_holds_waiting_still_fails_loudly(): void
    {
        $this->gatewayOff();
        $this->grade(1, 'WIN');
        $this->hold('SD-1', 1);

        $code = Artisan::call('picks:collect-paw');

        $this->assertSame(1, $code, 'A hold waiting with no gateway is a real failure.');
        $this->assertStringContainsString('Gateway not configured', Artisan::output());
    }
}
