<?php

namespace Tests\Feature\Picks;

use App\Models\Picks\PicksOrder;
use App\Services\Payments\AuthorizeNetGateway;
use App\Services\Picks\CheckoutService;
use App\Services\Picks\PicksEntitlementService;
use App\Services\Picks\PriceAuthority;
use App\Services\Picks\SalesLedgerService;
use App\Services\Picks\StorefrontCatalogueService;
use Mockery;

/**
 * Checkout's record of what it did, around the one call that moves money.
 *
 * Two orderings are load-bearing here, and neither is visible by reading the
 * happy path — they only matter when the request dies mid-way.
 *
 * First, charge_attempted_at has to be written BEFORE the gateway is called.
 * Written after, it would be absent on exactly the rows that need it: a cart
 * charged and never recorded would look identical to one abandoned before
 * payment, and picks:reconcile-orders would call a real debt litter.
 *
 * Second, the outcome has to be written to every row or none. A cart is one
 * charge covering several picks; half-recording it leaves the rest pending,
 * pending entitles nobody, and the buyer has paid for picks they cannot see.
 */
class CheckoutChargeRecordTest extends PicksDatabaseTestCase
{
    /** What charge_attempted_at looked like at the moment the gateway was called. */
    private mixed $stampAtChargeTime = 'not-called';

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function prices(int $cents = 2500): PriceAuthority
    {
        $prices = Mockery::mock(PriceAuthority::class);
        $prices->shouldReceive('resolve')->andReturn([
            'ok' => true,
            'amount_cents' => $cents,
            'reason' => null,
            'pick' => ['line' => 'Lakers -3.5', 'expert_name' => 'Marc', 'ecapper_id' => 'biglou', 'sport' => 'NBA'],
        ]);
        $prices->shouldReceive('reconcile')->andReturnNull();

        return $prices;
    }

    /**
     * A gateway that answers $ok, and — the point of this class — looks at the
     * database the moment it is called, so the ordering can be asserted
     * rather than assumed.
     */
    private function gateway(bool $ok = true): AuthorizeNetGateway
    {
        $gateway = Mockery::mock(AuthorizeNetGateway::class);
        $gateway->shouldReceive('isReady')->andReturn(true);
        $gateway->shouldReceive('charge')->andReturnUsing(function () use ($ok) {
            $this->stampAtChargeTime = PicksOrder::query()->value('charge_attempted_at');

            return [
                'ok' => $ok,
                'status' => $ok ? 'approved' : 'declined',
                'transaction_id' => $ok ? 'txn-1' : null,
                'auth_code' => $ok ? 'ABC123' : null,
                'response_code' => $ok ? '1' : '2',
                'message' => $ok ? 'Approved' : 'This transaction has been declined.',
                'card_last4' => '1111',
                'card_brand' => 'Visa',
            ];
        });

        return $gateway;
    }

    /**
     * A gateway whose call did not resolve: a timeout, or a reply we could
     * not read. Note what it does NOT return - no transaction id, no response
     * code. That is the whole difficulty: nothing downstream can match on it.
     */
    private function unresolvedGateway(string $status): AuthorizeNetGateway
    {
        $gateway = Mockery::mock(AuthorizeNetGateway::class);
        $gateway->shouldReceive('isReady')->andReturn(true);
        $gateway->shouldReceive('charge')->andReturn([
            'ok' => false,
            'status' => $status,
            'transaction_id' => null,
            'auth_code' => null,
            'response_code' => null,
            'message' => $status === 'unreachable'
                ? 'We could not reach the card network. Please try again.'
                : 'The card network returned something we could not read.',
            'card_last4' => null,
            'card_brand' => null,
        ]);

        return $gateway;
    }

    /**
     * A gateway whose transaction is held for review.
     *
     * Unlike the unresolved cases this DOES carry a transaction id - the
     * transaction exists, a person is looking at it. That is what lets the
     * fraud.* webhook find the order later.
     */
    private function heldGateway(): AuthorizeNetGateway
    {
        $gateway = Mockery::mock(AuthorizeNetGateway::class);
        $gateway->shouldReceive('isReady')->andReturn(true);
        $gateway->shouldReceive('charge')->andReturn([
            'ok' => false,
            'status' => 'held_for_review',
            'transaction_id' => 'txn-held-1',
            'auth_code' => null,
            'response_code' => '4',
            'message' => 'This payment is being reviewed. We will confirm shortly.',
            'card_last4' => '1111',
            'card_brand' => 'Visa',
        ]);

        return $gateway;
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return array<string, mixed>
     */
    private function checkoutWithKey(array $items, string $key, bool $approved = true): array
    {
        $service = new CheckoutService(
            $this->prices(),
            $this->gateway($approved),
            $this->catalogue(true)
        );

        return $service->checkout(
            $items,
            'm-1',
            1,
            'COMMON.ACCEPT.INAPP.PAYMENT',
            'tok_'.uniqid(),
            'card',
            false,
            [],
            $key
        );
    }

    /** @param list<array<string, mixed>> $items */
    private function checkoutHeld(array $items): array
    {
        $service = new CheckoutService(
            $this->prices(),
            $this->heldGateway(),
            $this->catalogue(true)
        );

        return $service->checkout($items, 'm-1', 1, 'COMMON.ACCEPT.INAPP.PAYMENT', 'tok_'.uniqid(), 'card');
    }

    /** @param list<array<string, mixed>> $items */
    private function checkoutUnresolved(array $items, string $status): array
    {
        $service = new CheckoutService(
            $this->prices(),
            $this->unresolvedGateway($status),
            $this->catalogue(true)
        );

        return $service->checkout($items, 'm-1', 1, 'COMMON.ACCEPT.INAPP.PAYMENT', 'tok_'.uniqid(), 'card');
    }

    private function catalogue(bool $reports = true): StorefrontCatalogueService
    {
        $catalogue = Mockery::mock(StorefrontCatalogueService::class);

        // Note what this returns rather than throws. The upstream call answers
        // status false on an outage; it does not raise. A try/catch alone never
        // sees it.
        $catalogue->shouldReceive('recordPurchases')->andReturn($reports
            ? ['status' => true, 'message' => 'Purchase recorded.', 'data' => []]
            : ['status' => false, 'message' => 'Purchase failed.', 'data' => []]);

        return $catalogue;
    }

    /** @param list<array<string, mixed>> $items */
    private function checkout(array $items, bool $approved = true, bool $reports = true): array
    {
        $service = new CheckoutService(
            $this->prices(),
            $this->gateway($approved),
            $this->catalogue($reports)
        );

        return $service->checkout($items, 'm-1', 1, 'COMMON.ACCEPT.INAPP.PAYMENT', 'tok_'.uniqid(), 'card');
    }

    private function item(int $pickId): array
    {
        return ['pick_id' => $pickId, 'purchase_type' => 'PREPAID', 'amount_cents' => 2500];
    }

    // -----------------------------------------------------------------
    // The stamp goes down before the money is asked for
    // -----------------------------------------------------------------

    public function test_the_attempt_is_recorded_before_the_gateway_is_called(): void
    {
        $result = $this->checkout([$this->item(1)]);

        $this->assertTrue($result['ok']);
        $this->assertNotNull(
            $this->stampAtChargeTime,
            'charge_attempted_at must already be set when charge() runs. Written afterwards, '
            .'a charged-but-unrecorded cart is indistinguishable from an abandoned one.'
        );
    }

    public function test_every_row_in_the_cart_is_stamped(): void
    {
        // The reconcile report groups by cart, and it reads the stamp off the
        // first row it finds. One unstamped row in a charged cart is enough to
        // misreport it.
        $this->checkout([$this->item(1), $this->item(2), $this->item(3)]);

        $this->assertSame(3, PicksOrder::count());
        $this->assertSame(
            0,
            PicksOrder::whereNull('charge_attempted_at')->count(),
            'No row of a charged cart may be left without the stamp.'
        );
    }

    public function test_the_stamp_survives_a_decline(): void
    {
        // A decline still reached the gateway. The row ends up failed, so
        // reconcile will not look at it, but the stamp is the honest record.
        $result = $this->checkout([$this->item(1)], approved: false);

        $this->assertFalse($result['ok']);
        $this->assertSame('payment_failed', $result['code']);

        $order = PicksOrder::first();
        $this->assertSame(PicksOrder::STATUS_FAILED, $order->status);
        $this->assertNotNull($order->charge_attempted_at);
    }

    public function test_a_cart_rejected_before_the_gateway_is_never_stamped(): void
    {
        // Nothing reached the gateway, so nothing may suggest it did. This is
        // the case --abandon is allowed to close out.
        $prices = Mockery::mock(PriceAuthority::class);
        $prices->shouldReceive('resolve')->andReturn([
            'ok' => false,
            'amount_cents' => 0,
            'reason' => PriceAuthority::REASON_NOT_LIVE,
            'pick' => null,
        ]);
        $prices->shouldReceive('reconcile')->andReturnNull();

        $gateway = Mockery::mock(AuthorizeNetGateway::class);
        $gateway->shouldReceive('isReady')->andReturn(true);
        $gateway->shouldReceive('charge')->never();

        $service = new CheckoutService($prices, $gateway, $this->catalogue());
        $result = $service->checkout([$this->item(1)], 'm-1', 1, 'desc', 'tok', 'card');

        $this->assertFalse($result['ok']);
        $this->assertSame('unavailable', $result['code']);
        // Priced before any row is written, so there is nothing to stamp.
        $this->assertSame(0, PicksOrder::count());
    }

    // -----------------------------------------------------------------
    // All rows or none
    // -----------------------------------------------------------------

    public function test_a_successful_charge_is_recorded_against_every_row(): void
    {
        $this->checkout([$this->item(1), $this->item(2), $this->item(3)]);

        $this->assertSame(3, PicksOrder::where('status', PicksOrder::STATUS_CAPTURED)->count());
        $this->assertSame(
            0,
            PicksOrder::where('status', PicksOrder::STATUS_PENDING)->count(),
            'A pending row left behind a successful charge is a pick someone paid for and cannot see.'
        );
        $this->assertSame(3, PicksOrder::where('gateway_transaction_id', 'txn-1')->count());
    }

    public function test_the_whole_cart_shares_one_charge(): void
    {
        // Gateway fees are per transaction, and the webhook matches on the
        // transaction id, so every row of a cart must carry the same one.
        $this->checkout([$this->item(1), $this->item(2)]);

        $this->assertSame(1, PicksOrder::distinct()->count('cart_ref'));
        $this->assertSame(1, PicksOrder::distinct()->count('gateway_transaction_id'));
    }

    public function test_a_paw_cart_is_held_not_captured(): void
    {
        config(['picks.allow_paw_on_card' => true]);

        $result = $this->checkout([
            ['pick_id' => 1, 'purchase_type' => 'PAW', 'amount_cents' => 2500],
        ]);

        $this->assertTrue($result['ok'], 'PAW on card should be allowed once the flag is on.');
        $this->assertSame('authorized', $result['code']);

        $order = PicksOrder::first();
        $this->assertSame(PicksOrder::STATUS_AUTHORIZED, $order->status);
        $this->assertNull($order->captured_at, 'A hold has taken no money, so there is no capture time.');
        $this->assertNotNull($order->charge_attempted_at);
    }

    public function test_paw_on_card_is_refused_while_the_flag_is_off(): void
    {
        // The other half of the same gate, and the one that matters: a hold
        // nobody captures is a free pick. Nothing may reach the gateway.
        config(['picks.allow_paw_on_card' => false]);

        $gateway = Mockery::mock(AuthorizeNetGateway::class);
        $gateway->shouldReceive('isReady')->andReturn(true);
        $gateway->shouldReceive('charge')->never();

        $service = new CheckoutService($this->prices(), $gateway, $this->catalogue());
        $result = $service->checkout(
            [['pick_id' => 1, 'purchase_type' => 'PAW', 'amount_cents' => 2500]],
            'm-1',
            1,
            'desc',
            'tok',
            'card'
        );

        $this->assertFalse($result['ok']);
        $this->assertSame('paw_card_unavailable', $result['code']);
        $this->assertSame(0, PicksOrder::count(), 'Refused before any row is written.');
    }

    public function test_a_mixed_cart_is_refused_before_anything_is_written(): void
    {
        // One Accept.js token authorises one transaction, and a hold and a
        // capture cannot be the same transaction.
        $gateway = Mockery::mock(AuthorizeNetGateway::class);
        $gateway->shouldReceive('isReady')->andReturn(true);
        $gateway->shouldReceive('charge')->never();

        $service = new CheckoutService($this->prices(), $gateway, $this->catalogue());
        $result = $service->checkout([
            ['pick_id' => 1, 'purchase_type' => 'PREPAID', 'amount_cents' => 2500],
            ['pick_id' => 2, 'purchase_type' => 'PAW', 'amount_cents' => 2500],
        ], 'm-1', 1, 'desc', 'tok', 'card');

        $this->assertFalse($result['ok']);
        $this->assertSame('mixed_cart', $result['code']);
        $this->assertSame(0, PicksOrder::count());
    }

    public function test_the_server_price_is_used_not_the_browsers(): void
    {
        // The browser's amount_cents is advisory. If it were ever trusted, the
        // page could name its own price.
        $this->checkout([['pick_id' => 1, 'purchase_type' => 'PREPAID', 'amount_cents' => 1]]);

        $this->assertSame(2500, (int) PicksOrder::first()->amount_cents);
    }

    // -----------------------------------------------------------------
    // Whether the sale reached the capper report
    // -----------------------------------------------------------------

    public function test_a_reported_sale_is_recorded_as_reported(): void
    {
        $this->checkout([$this->item(1)]);

        $this->assertTrue(data_get(PicksOrder::first()->meta, 'sale.reported'));
    }

    /**
     * The gap this closes. The upstream call RETURNS status false on an
     * outage — it does not throw — so the old try/catch never saw it and the
     * return value was discarded. The sale was then missing from the capper
     * report with nothing recording which ones.
     */
    public function test_an_unreported_sale_is_findable_afterwards(): void
    {
        $result = $this->checkout([$this->item(1)], reports: false);

        // The buyer paid and must still get their picks.
        $this->assertTrue($result['ok']);
        $this->assertSame(PicksOrder::STATUS_CAPTURED, PicksOrder::first()->status);

        $note = data_get(PicksOrder::first()->meta, 'sale');
        $this->assertFalse($note['reported'], 'An unreported sale must be findable, not silent.');
        $this->assertSame('Purchase failed.', $note['report_message']);
    }

    public function test_every_row_of_the_cart_carries_the_reporting_result(): void
    {
        // Capper share is per pick, so one unflagged row is one sale nobody
        // can account for.
        $this->checkout([$this->item(1), $this->item(2), $this->item(3)], reports: false);

        $this->assertSame(3, PicksOrder::count());
        foreach (PicksOrder::all() as $order) {
            $this->assertFalse(data_get($order->meta, 'sale.reported'));
        }
    }

    /**
     * meta also holds the delivery snapshot — the write-up the buyer is served
     * and the record for a grading dispute. Writing the sale note must merge,
     * never replace.
     */
    public function test_the_reporting_note_does_not_destroy_the_delivery_snapshot(): void
    {
        $this->checkout([$this->item(1)], reports: false);

        $meta = PicksOrder::first()->meta;

        $this->assertArrayHasKey('sale', $meta);
        $this->assertArrayHasKey('delivery', $meta, 'The snapshot is what the buyer gets. It must survive.');
        $this->assertSame('Marc', $meta['expert']);
    }

    public function test_a_failed_payment_reports_no_sale_at_all(): void
    {
        // Nothing was taken, so there is nothing to report and no gap to flag.
        $this->checkout([$this->item(1)], approved: false);

        $this->assertNull(data_get(PicksOrder::first()->meta, 'sale'));
    }

    // -----------------------------------------------------------------
    // What reconcile would make of the result
    // -----------------------------------------------------------------

    public function test_a_finished_checkout_leaves_nothing_for_reconcile(): void
    {
        $this->checkout([$this->item(1), $this->item(2)]);

        // The end-to-end point of the fix: a checkout that completes leaves no
        // pending rows at all, so the reconcile report stays empty.
        $this->assertSame(0, PicksOrder::where('status', PicksOrder::STATUS_PENDING)->count());
    }

    // -----------------------------------------------------------------
    // Against the real reporting service, not a mock of it
    // -----------------------------------------------------------------

    /**
     * The mock cannot catch this one, because the behaviour lives in the real
     * service: with PICKS_PURCHASE_API_ACTIVE off it stores the sale locally
     * and answers SUCCESS. The note must say so, or the ledger shows a green
     * tick for every sale in the configuration production runs in today.
     */
    public function test_a_sale_stored_locally_is_marked_local_not_reported(): void
    {
        config(['picks.purchase_api_active' => false]);

        $service = new CheckoutService(
            $this->prices(),
            $this->gateway(true),
            app(StorefrontCatalogueService::class)   // the real one
        );

        $service->checkout([$this->item(1)], 'm-1', 1, 'desc', 'tok', 'card');

        $note = data_get(PicksOrder::first()->meta, 'sale');

        $this->assertTrue($note['reported'], 'Storing locally is not a failure.');
        $this->assertSame('local', $note['mode'], 'But upstream has not been told.');
        $this->assertSame(
            'local',
            app(SalesLedgerService::class)->gatesFor(PicksOrder::first())['sale'],
            'And the ledger must not call that reported.'
        );
    }

    public function test_the_mode_follows_the_switch(): void
    {
        config(['picks.purchase_api_active' => true]);

        $this->checkout([$this->item(1)]);

        $this->assertSame('upstream', data_get(PicksOrder::first()->meta, 'sale.mode'));
    }

    // -----------------------------------------------------------------
    // The reference an order is stamped with, and the one delivery uses
    // -----------------------------------------------------------------

    /**
     * These have to be the same string or a buyer loses access to picks they
     * paid for, silently. The derivation was written out twice — once in the
     * controller, once in PicksEntitlementService — and agreed only by
     * coincidence of nobody having edited either.
     */
    public function test_the_order_is_stamped_with_the_reference_delivery_looks_up(): void
    {
        $user = new \App\Models\User();
        $user->id = 4242;

        $this->actingAs($user);

        $service = new CheckoutService($this->prices(), $this->gateway(true), $this->catalogue());
        $service->checkout(
            [$this->item(1)],
            app(PicksEntitlementService::class)->memberRef(),
            $user->id,
            'desc',
            'tok',
            'card'
        );

        $order = PicksOrder::first();

        $this->assertSame('4242', $order->member_ref);
        $this->assertSame(
            app(PicksEntitlementService::class)->memberRef(),
            $order->member_ref,
            'An order stamped with one reference and read back by another is a paid pick nobody can see.'
        );

        // And the end that matters: entitlement actually finds it.
        $this->assertTrue(app(PicksEntitlementService::class)->owns('1', null));
    }

    // -----------------------------------------------------------------
    // Who sold it, and what it was paid with
    // -----------------------------------------------------------------

    public function test_the_capper_is_recorded_on_the_order(): void
    {
        $this->checkout([$this->item(1)]);

        $this->assertSame('biglou', PicksOrder::query()->value('ecapper_id'));
    }

    public function test_a_card_sale_records_the_whole_amount_as_money(): void
    {
        $this->checkout([$this->item(1)]);

        $order = PicksOrder::query()->first();
        $this->assertSame(2500, (int) $order->cash_cents);
        $this->assertSame(0, $order->playbucks(), 'no tokens were involved');
        $this->assertSame(2500, $order->capperBasisCents(), 'so the capper earns on all of it');
        $this->assertTrue($order->fundingReconciles());
    }

    public function test_a_pick_with_no_capper_id_records_null_rather_than_the_name(): void
    {
        $prices = Mockery::mock(PriceAuthority::class);
        $prices->shouldReceive('resolve')->andReturn([
            'ok' => true,
            'amount_cents' => 2500,
            'reason' => null,
            // A display name but no id — the case that produced 38 spellings
            // for ~15 people on the Romper side.
            'pick' => ['line' => 'Lakers -3.5', 'expert_name' => 'Marc Lawrence', 'sport' => 'NBA'],
        ]);
        $prices->shouldReceive('reconcile')->andReturnNull();

        $service = new CheckoutService($prices, $this->gateway(true), $this->catalogue());
        $service->checkout([$this->item(1)], 'm-1', 1, 'COMMON.ACCEPT.INAPP.PAYMENT', 'tok_x', 'card');

        $this->assertNull(
            PicksOrder::query()->value('ecapper_id'),
            'better unattributed than a name that splits one person into several'
        );
    }

    public function test_an_empty_capper_id_is_stored_as_null_not_an_empty_string(): void
    {
        $prices = Mockery::mock(PriceAuthority::class);
        $prices->shouldReceive('resolve')->andReturn([
            'ok' => true,
            'amount_cents' => 2500,
            'reason' => null,
            'pick' => ['line' => 'Lakers -3.5', 'ecapper_id' => '   ', 'sport' => 'NBA'],
        ]);
        $prices->shouldReceive('reconcile')->andReturnNull();

        $service = new CheckoutService($prices, $this->gateway(true), $this->catalogue());
        $service->checkout([$this->item(1)], 'm-1', 1, 'COMMON.ACCEPT.INAPP.PAYMENT', 'tok_y', 'card');

        $this->assertNull(PicksOrder::query()->value('ecapper_id'));
    }

    // -----------------------------------------------------------------
    // A charge whose outcome we never learned
    //
    // Reported by Eric, 2026-12-18. A timeout or an unreadable reply was
    // written off as failed. The card may well have been charged - failed
    // rows carry no transaction id, picks:reconcile-orders only scans
    // pending, and the webhook matches on transaction id, so nothing could
    // ever find them again. The buyer had paid and had nothing.
    // -----------------------------------------------------------------

    /**
     * @dataProvider unresolvedStatuses
     */
    public function test_an_unresolved_charge_stays_pending(string $status): void
    {
        $result = $this->checkoutUnresolved([$this->item(1)], $status);

        $this->assertFalse($result['ok']);

        $order = PicksOrder::query()->first();
        $this->assertSame(
            PicksOrder::STATUS_PENDING,
            $order->status,
            $status.' means we do not know, not that it failed. Marked failed, '
            .'the row is invisible to reconcile and to the webhook, and the money is lost.'
        );
    }

    /**
     * @dataProvider unresolvedStatuses
     */
    public function test_an_unresolved_charge_is_visible_to_reconcile(string $status): void
    {
        $this->checkoutUnresolved([$this->item(1)], $status);

        $order = PicksOrder::query()->first();

        // This pair is exactly what ReconcileOrders partitions on: pending,
        // with the gateway provably reached. Anything else lands in the
        // "never reached the gateway" bucket, which --abandon may close out.
        $this->assertSame(PicksOrder::STATUS_PENDING, $order->status);
        $this->assertNotNull(
            $order->charge_attempted_at,
            'Without this the row reads as abandoned and can be written off.'
        );
    }

    /**
     * @dataProvider unresolvedStatuses
     */
    public function test_an_unresolved_charge_does_not_claim_the_payment_failed(string $status): void
    {
        $result = $this->checkoutUnresolved([$this->item(1)], $status);

        $this->assertSame(
            'payment_unconfirmed',
            $result['code'] ?? null,
            'Telling someone their payment failed when their card may be debited '
            .'is the one answer guaranteed to be wrong half the time.'
        );
    }

    /** A real decline is still a real decline - this must not swallow those. */
    public function test_a_declined_charge_is_still_marked_failed(): void
    {
        $this->checkout([$this->item(1)], false);

        $this->assertSame(
            PicksOrder::STATUS_FAILED,
            PicksOrder::query()->first()->status,
            'A decline is a known outcome. Leaving it pending would strand it in reconcile forever.'
        );
    }

    /** @return array<string, array{string}> */
    public static function unresolvedStatuses(): array
    {
        return [
            'timed out' => ['unreachable'],
            'unreadable reply' => ['bad_response'],
        ];
    }

    // -----------------------------------------------------------------
    // Nothing is bought twice
    //
    // Raised by Eric, 2026-12-18. The same pick could sit in one cart
    // twice, and a pick already owned could be bought again. Either way the
    // member is charged a second time for something they already have.
    // -----------------------------------------------------------------

    public function test_the_same_pick_twice_in_one_cart_is_refused(): void
    {
        $result = $this->checkout([$this->item(1), $this->item(1)]);

        $this->assertFalse($result['ok']);
        $this->assertSame('duplicate_in_cart', $result['code']);
        $this->assertSame(0, PicksOrder::query()->count(), 'Nothing may be written, and nothing charged.');
    }

    /** @dataProvider ownedStatuses */
    public function test_a_pick_already_owned_cannot_be_bought_again(string $status): void
    {
        $this->ownedOrder(1, $status);

        $result = $this->checkout([$this->item(1)]);

        $this->assertFalse($result['ok']);
        $this->assertSame('already_owned', $result['code']);

        // Still just the one order - the pre-existing one.
        $this->assertSame(1, PicksOrder::query()->count());
    }

    /**
     * The statuses that must NOT block a repurchase.
     *
     * A refunded, voided or failed order means the member does not have the
     * pick. Blocking those would lock someone out of a pick they tried to buy
     * and never got, which is worse than the bug this guard fixes.
     *
     * @dataProvider unownedStatuses
     */
    public function test_a_refunded_or_failed_pick_can_be_bought_again(string $status): void
    {
        $this->ownedOrder(1, $status);

        $result = $this->checkout([$this->item(1)]);

        $this->assertTrue(
            $result['ok'],
            'A '.$status.' order does not mean the member owns the pick.'
        );
    }

    /** The guard must not touch an ordinary cart of different picks. */
    public function test_a_cart_of_different_picks_still_goes_through(): void
    {
        $result = $this->checkout([$this->item(1), $this->item(2), $this->item(3)]);

        $this->assertTrue($result['ok']);
        $this->assertSame(3, PicksOrder::query()->count());
    }

    /** One member owning a pick does not stop anybody else buying it. */
    public function test_another_members_order_does_not_block_the_buyer(): void
    {
        $this->ownedOrder(1, PicksOrder::STATUS_CAPTURED, 'someone-else');

        $result = $this->checkout([$this->item(1)]);

        $this->assertTrue($result['ok'], 'The guard is per member, not per pick.');
    }

    /** @return array<string, array{string}> */
    public static function ownedStatuses(): array
    {
        return [
            'paid for' => [PicksOrder::STATUS_CAPTURED],
            'a PAW hold' => [PicksOrder::STATUS_AUTHORIZED],
            'a charge in flight' => [PicksOrder::STATUS_PENDING],
        ];
    }

    /** @return array<string, array{string}> */
    public static function unownedStatuses(): array
    {
        return [
            'refunded' => [PicksOrder::STATUS_REFUNDED],
            'voided' => [PicksOrder::STATUS_VOIDED],
            'failed' => [PicksOrder::STATUS_FAILED],
        ];
    }

    private function ownedOrder(int $pickId, string $status, string $memberRef = 'm-1'): PicksOrder
    {
        return PicksOrder::create([
            'order_ref' => 'SD-OWNED-'.$pickId.'-'.$status.'-'.$memberRef,
            'cart_ref' => 'CART-OWNED-'.$pickId.'-'.$status,
            'member_ref' => $memberRef,
            'pick_id' => $pickId,
            'purchase_type' => 'PREPAID',
            'status' => $status,
            'amount_cents' => 2500,
            'currency' => 'USD',
            'gateway' => 'authorizenet',
            'channel' => 'card',
            'bought_at' => now(),
            'meta' => [],
        ]);
    }

    // -----------------------------------------------------------------
    // Held for review is not a decline
    //
    // Raised by Eric, 2026-12-19. responseCode 4 means a person is looking at
    // the transaction and it may be approved minutes later. Marked failed - and
    // with `failed` now terminal for webhooks - the approval could never be
    // applied, so the buyer was charged and got nothing.
    // -----------------------------------------------------------------

    public function test_a_held_payment_stays_pending(): void
    {
        $this->checkoutHeld([$this->item(1)]);

        $this->assertSame(
            PicksOrder::STATUS_PENDING,
            PicksOrder::query()->first()->status,
            'A review in progress is not a failure, and failed is terminal.'
        );
    }

    /** The transaction id has to be kept, or the fraud webhook cannot match it. */
    public function test_a_held_payment_keeps_its_transaction_id(): void
    {
        $this->checkoutHeld([$this->item(1)]);

        $this->assertSame(
            'txn-held-1',
            PicksOrder::query()->first()->gateway_transaction_id,
            'Without this the reviewer decision has nothing to find.'
        );
    }

    public function test_a_held_payment_says_it_is_in_review(): void
    {
        $result = $this->checkoutHeld([$this->item(1)]);

        $this->assertSame('payment_in_review', $result['code'] ?? null);
    }

    // -----------------------------------------------------------------
    // The same attempt, sent twice
    //
    // Eric's answer, 2026-12-19: the page mints a key per checkout attempt,
    // reuses it on a retry, and a repeat returns the ORIGINAL result rather
    // than an error. The buyer double-clicked or the connection dropped -
    // they should see what actually happened, not a second opinion.
    // -----------------------------------------------------------------

    public function test_a_repeated_attempt_charges_only_once(): void
    {
        $key = 'attempt-aaaa';

        $this->checkoutWithKey([$this->item(1)], $key);
        $this->checkoutWithKey([$this->item(1)], $key);

        $this->assertSame(
            1,
            PicksOrder::query()->count(),
            'The second send must not create a second order, nor a second charge.'
        );
    }

    public function test_a_repeated_attempt_returns_the_original_result(): void
    {
        $key = 'attempt-bbbb';

        $first = $this->checkoutWithKey([$this->item(1)], $key);
        $second = $this->checkoutWithKey([$this->item(1)], $key);

        $this->assertTrue($second['ok'], 'A repeat of a success is a success, not an error.');
        $this->assertSame($first['code'], $second['code']);
        $this->assertSame(
            $first['data']['cart_ref'],
            $second['data']['cart_ref'],
            'The same cart, not a new one.'
        );
        $this->assertTrue($second['data']['replayed']);
    }

    /**
     * A retry of a SUCCESSFUL cart must be answered, not refused.
     *
     * This is why the replay guard stands in front of the duplicate-pick
     * guard: to that one, a retry of a paid cart looks exactly like buying a
     * pick you already own.
     */
    public function test_a_retry_of_a_paid_cart_is_not_refused_as_a_duplicate(): void
    {
        $key = 'attempt-cccc';

        $this->checkoutWithKey([$this->item(1)], $key);
        $second = $this->checkoutWithKey([$this->item(1)], $key);

        $this->assertNotSame('already_owned', $second['code'] ?? null);
        $this->assertTrue($second['ok']);
    }

    /** A different attempt is a different purchase, and still guarded. */
    public function test_a_new_key_for_an_owned_pick_is_still_refused(): void
    {
        $this->checkoutWithKey([$this->item(1)], 'attempt-dddd');
        $second = $this->checkoutWithKey([$this->item(1)], 'attempt-eeee');

        $this->assertSame(
            'already_owned',
            $second['code'] ?? null,
            'A fresh attempt on a pick they own is the case the duplicate guard is for.'
        );
    }

    public function test_a_repeated_decline_replays_the_decline(): void
    {
        $key = 'attempt-ffff';

        $this->checkoutWithKey([$this->item(1)], $key, approved: false);
        $second = $this->checkoutWithKey([$this->item(1)], $key, approved: false);

        $this->assertFalse($second['ok']);
        $this->assertSame('payment_failed', $second['code']);
        $this->assertSame(1, PicksOrder::query()->count());
    }

    /** Each line gets its own key, because the column is unique per row. */
    public function test_every_row_of_a_cart_gets_its_own_key(): void
    {
        $this->checkoutWithKey([$this->item(1), $this->item(2), $this->item(3)], 'attempt-gggg');

        $keys = PicksOrder::query()->pluck('idempotency_key');

        $this->assertCount(3, $keys);
        $this->assertCount(3, array_unique($keys->all()), 'A unique column cannot take the same value twice.');

        foreach ($keys as $k) {
            $this->assertStringStartsWith('attempt-gggg-', (string) $k);
        }
    }

    /** Without a key nothing changes - the column stays null, as it was. */
    public function test_a_checkout_without_a_key_still_works(): void
    {
        $result = $this->checkout([$this->item(1)]);

        $this->assertTrue($result['ok']);
        $this->assertNull(PicksOrder::query()->first()->idempotency_key);
    }

    /** Spacing and case must not make a retry look like a new attempt. */
    public function test_the_key_is_normalised(): void
    {
        $this->checkoutWithKey([$this->item(1)], 'Attempt-HHHH');
        $second = $this->checkoutWithKey([$this->item(1)], '  attempt-hhhh  ');

        $this->assertTrue($second['data']['replayed'] ?? false);
        $this->assertSame(1, PicksOrder::query()->count());
    }
}
