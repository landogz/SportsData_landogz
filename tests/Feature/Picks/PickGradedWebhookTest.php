<?php

namespace Tests\Feature\Picks;

use App\Models\Picks\PicksOrder;
use App\Services\Picks\PickGradedWebhook;
use Mockery;

/**
 * Where the Experts app posts `pick.graded`.
 *
 * The property worth defending first is a negative one: this endpoint learns
 * that a play finished and writes it down. It does not capture a hold. Their
 * sender times out at 15 seconds and retries a non-2xx, so a gateway call
 * inline would risk charging a card in a request the other side has already
 * abandoned — and charging it again on the retry. Settlement stays with
 * picks:collect-paw, which is the single place a card is touched.
 *
 * The response codes are the inverse of the Authorize.Net receiver's, and for
 * a reason worth keeping straight. That sender deactivates an endpoint that
 * keeps failing, so everything signed must answer 200. This one abandons an
 * event after 8 attempts but never disables the endpoint, so a 503 is the
 * right answer when a retry might actually succeed.
 */
class PickGradedWebhookTest extends PicksDatabaseTestCase
{
    private const URL = '/api/v1/picks/webhooks/pick-graded';

    private const SECRET = '0123456789abcdef0123456789abcdef0123456789abcdef0123456789abcdef';

    protected function setUp(): void
    {
        parent::setUp();
        config(['picks.storefront_signing_secret' => self::SECRET]);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** Post a body signed the way Admin::send_graded_webhooks() signs it. */
    private function send(array|string $payload, array $headers = [])
    {
        $body = is_string($payload) ? $payload : json_encode($payload);
        $ts = (string) time();

        return $this->call('POST', self::URL, [], [], [], array_merge([
            'HTTP_X_SD_TIMESTAMP' => $ts,
            'HTTP_X_SD_SIGNATURE' => hash_hmac('sha256', $ts."\nPOST\n".$body, self::SECRET),
            'HTTP_X_SD_EVENT' => 'pick.graded',
            'CONTENT_TYPE' => 'application/json',
        ], $headers), $body);
    }

    private function graded(array $overrides = []): array
    {
        return array_merge([
            'event' => 'pick.graded',
            'order_ref' => 'SD-1',
            'member_ref' => 'm-1',
            'pick_id' => 1700,
            'outcome_wl' => 'WIN',
            'score' => '27-24',
            'graded_at' => '2026-12-07 19:40:00',
            'billable' => true,
        ], $overrides);
    }

    private function order(array $overrides = []): PicksOrder
    {
        return PicksOrder::create(array_merge([
            'order_ref' => 'SD-1',
            'cart_ref' => 'CART-1',
            'member_ref' => 'm-1',
            'pick_id' => 1700,
            'purchase_type' => 'PAW',
            'status' => PicksOrder::STATUS_AUTHORIZED,
            'amount_cents' => 2500,
            'currency' => 'USD',
            'gateway' => 'authorizenet',
            'gateway_transaction_id' => 'txn-1',
            'channel' => 'card',
            'bought_at' => now(),
            'meta' => [],
        ], $overrides));
    }

    // -----------------------------------------------------------------
    // It writes down an outcome. It does not take money.
    // -----------------------------------------------------------------

    public function test_a_win_is_recorded_without_charging_anything(): void
    {
        $order = $this->order();

        $this->send($this->graded())
            ->assertStatus(200)
            ->assertJson(['status' => true, 'reason' => 'recorded', 'orders' => 1]);

        $fresh = $order->fresh();
        $note = data_get($fresh->meta, 'graded');

        $this->assertSame('WIN', $note['outcome_wl']);
        $this->assertSame('27-24', $note['score']);
        $this->assertTrue($note['billable']);
        $this->assertSame('1700', $note['leg_pick_id']);
        $this->assertNotEmpty($note['received_at']);

        // The whole reason settlement lives in a command instead of here.
        $this->assertSame(PicksOrder::STATUS_AUTHORIZED, $fresh->status);
        $this->assertNull($fresh->captured_at);
    }

    public function test_a_billable_win_still_does_not_capture(): void
    {
        // `billable: true` is the flag that eventually leads to a charge. It
        // is recorded, not acted on — acting on it here is the bug this
        // separation exists to prevent.
        $order = $this->order();

        $this->send($this->graded(['billable' => true, 'outcome_wl' => 'WIN']))->assertStatus(200);

        $this->assertSame(PicksOrder::STATUS_AUTHORIZED, $order->fresh()->status);
        $this->assertTrue(data_get($order->fresh()->meta, 'graded.billable'));
    }

    public function test_the_outcome_is_normalised_to_upper_case(): void
    {
        // Both grading vocabularies pass through here. Storing 'win' and 'WIN'
        // as different strings is how the readers downstream drift apart.
        $order = $this->order();

        $this->send($this->graded(['outcome_wl' => ' win ']))->assertStatus(200);

        $this->assertSame('WIN', data_get($order->fresh()->meta, 'graded.outcome_wl'));
    }

    // -----------------------------------------------------------------
    // Only a live hold is annotated
    // -----------------------------------------------------------------

    /**
     * A settled order is already resolved. A late event must not read as new
     * information about it — picks:collect-paw looks at meta, and a grade
     * appearing on a voided order invites exactly the wrong second look.
     *
     * @dataProvider resolvedStatuses
     */
    public function test_a_resolved_order_is_not_annotated(string $status): void
    {
        $order = $this->order(['status' => $status]);

        $this->send($this->graded())
            ->assertStatus(200)
            ->assertJson(['status' => true, 'reason' => 'recorded', 'orders' => 0]);

        $this->assertNull(data_get($order->fresh()->meta, 'graded'));
        $this->assertSame($status, $order->fresh()->status);
    }

    public static function resolvedStatuses(): array
    {
        return [
            'captured' => [PicksOrder::STATUS_CAPTURED],
            'voided' => [PicksOrder::STATUS_VOIDED],
            'refunded' => [PicksOrder::STATUS_REFUNDED],
            'failed' => [PicksOrder::STATUS_FAILED],
            'pending' => [PicksOrder::STATUS_PENDING],
        ];
    }

    // -----------------------------------------------------------------
    // Which orders an event concerns
    // -----------------------------------------------------------------

    public function test_order_ref_wins_over_pick_id(): void
    {
        // order_ref is ours and we sent it upstream with the sale, so it is
        // the authority even when another hold shares the pick.
        $mine = $this->order(['order_ref' => 'SD-1', 'gateway_transaction_id' => 'txn-1']);
        $someone_else = $this->order([
            'order_ref' => 'SD-2',
            'cart_ref' => 'CART-2',
            'member_ref' => 'm-2',
            'gateway_transaction_id' => 'txn-2',
        ]);

        $this->send($this->graded(['order_ref' => 'SD-1']))
            ->assertJson(['orders' => 1]);

        $this->assertNotNull(data_get($mine->fresh()->meta, 'graded'));
        $this->assertNull(data_get($someone_else->fresh()->meta, 'graded'));
    }

    public function test_pick_id_is_the_fallback_when_no_order_ref_is_sent(): void
    {
        $order = $this->order();

        $this->send($this->graded(['order_ref' => '']))
            ->assertStatus(200)
            ->assertJson(['reason' => 'recorded', 'orders' => 1]);

        $this->assertSame('WIN', data_get($order->fresh()->meta, 'graded.outcome_wl'));
    }

    public function test_the_pick_id_fallback_never_reaches_a_settled_order(): void
    {
        // A captured order for the same pick could belong to an entirely
        // different sale. Matching it on pick_id alone would annotate a
        // stranger's finished purchase.
        $settled = $this->order(['status' => PicksOrder::STATUS_CAPTURED]);

        $this->send($this->graded(['order_ref' => '']))
            ->assertStatus(200)
            ->assertJson(['reason' => 'unknown_order', 'orders' => 0]);

        $this->assertNull(data_get($settled->fresh()->meta, 'graded'));
    }

    public function test_the_pick_id_fallback_ignores_prepaid(): void
    {
        // Prepaid was charged and delivered at checkout. There is no hold to
        // annotate and nothing downstream reads it.
        $prepaid = $this->order(['purchase_type' => 'PREPAID']);

        $this->send($this->graded(['order_ref' => '']))
            ->assertJson(['reason' => 'unknown_order', 'orders' => 0]);

        $this->assertNull(data_get($prepaid->fresh()->meta, 'graded'));
    }

    public function test_an_unknown_order_is_acknowledged(): void
    {
        // Predates card payments, or its record_purchase never landed. A
        // retry cannot conjure the row, so asking for one is pointless.
        $this->send($this->graded(['order_ref' => 'SD-NOPE', 'pick_id' => 999999]))
            ->assertStatus(200)
            ->assertJson(['status' => true, 'reason' => 'unknown_order', 'orders' => 0]);
    }

    public function test_an_event_naming_no_subject_is_reported_as_unhandled(): void
    {
        $this->send($this->graded(['order_ref' => '', 'pick_id' => '']))
            ->assertStatus(200)
            ->assertJson(['status' => false, 'reason' => 'no_subject', 'orders' => 0]);
    }

    public function test_an_event_we_do_not_handle_is_acknowledged(): void
    {
        $order = $this->order();

        $this->send($this->graded(['event' => 'pick.published']))
            ->assertStatus(200)
            ->assertJson(['status' => true, 'reason' => 'unhandled_event', 'orders' => 0]);

        $this->assertNull(data_get($order->fresh()->meta, 'graded'));
    }

    // -----------------------------------------------------------------
    // The same event arriving more than once
    // -----------------------------------------------------------------

    public function test_the_same_event_twice_is_recorded_once(): void
    {
        // Their uq_dedupe stops a grade being QUEUED twice. It does nothing
        // about the same event being DELIVERED twice, which every retry does.
        $this->order();

        $this->send($this->graded())->assertJson(['reason' => 'recorded', 'orders' => 1]);
        $this->send($this->graded())
            ->assertStatus(200)
            ->assertJson(['status' => true, 'reason' => 'duplicate', 'orders' => 0]);
    }

    public function test_each_leg_of_a_package_is_its_own_event(): void
    {
        // A multi-leg ticket raises one event per leg, so the fingerprint has
        // to separate them or only the first leg would ever be recorded.
        $order = $this->order(['pick_id' => null, 'group_key' => 'PKG-1']);

        $this->send($this->graded(['pick_id' => 1700]))->assertJson(['reason' => 'recorded']);
        $this->send($this->graded(['pick_id' => 1701]))
            ->assertJson(['reason' => 'recorded', 'orders' => 1]);

        // Last leg in wins the note; what matters is that the second was not
        // swallowed as a repeat of the first.
        $this->assertSame('1701', data_get($order->fresh()->meta, 'graded.leg_pick_id'));
    }

    public function test_a_corrected_outcome_is_not_mistaken_for_a_repeat(): void
    {
        // The fingerprint covers the outcome, so a re-grade from WIN to LOSS
        // gets through. It has to: that correction decides whether the hold is
        // captured or released.
        $order = $this->order();

        $this->send($this->graded(['outcome_wl' => 'WIN']))->assertJson(['reason' => 'recorded']);
        $this->send($this->graded(['outcome_wl' => 'LOSS']))
            ->assertStatus(200)
            ->assertJson(['reason' => 'recorded', 'orders' => 1]);

        $this->assertSame('LOSS', data_get($order->fresh()->meta, 'graded.outcome_wl'));
    }

    // -----------------------------------------------------------------
    // Response codes
    // -----------------------------------------------------------------

    public function test_an_unverified_event_is_refused_and_records_nothing(): void
    {
        $order = $this->order();

        $this->send($this->graded(), ['HTTP_X_SD_SIGNATURE' => str_repeat('0', 64)])
            ->assertStatus(401);

        $this->assertNull(data_get($order->fresh()->meta, 'graded'));
    }

    public function test_an_unsigned_event_is_refused(): void
    {
        // The case their sender actually produces: on a webhook_url lookup
        // miss it delivers the event with an empty signature.
        $body = json_encode($this->graded());

        $this->call('POST', self::URL, [], [], [], [
            'HTTP_X_SD_TIMESTAMP' => (string) time(),
            'HTTP_X_SD_SIGNATURE' => '',
            'CONTENT_TYPE' => 'application/json',
        ], $body)->assertStatus(401);
    }

    public function test_a_signed_but_unparseable_body_is_not_retried(): void
    {
        // The same bytes would arrive again, so a retry is wasted.
        $this->send('{ broken')
            ->assertStatus(200)
            ->assertJson(['status' => false, 'reason' => 'unparseable']);
    }

    /**
     * The one case that asks for a retry.
     *
     * A failure on our side — the database away, say — is ours to fix, and
     * their backoff gives roughly four hours to do it. Answering 200 here
     * would discard the event permanently: their uq_dedupe means re-grading
     * cannot queue it again.
     */
    public function test_an_unexpected_failure_asks_to_be_retried(): void
    {
        $broken = Mockery::mock(PickGradedWebhook::class);
        $broken->shouldReceive('verify')->andReturn(true);
        $broken->shouldReceive('handle')->andThrow(new \RuntimeException('database has gone away'));
        $this->app->instance(PickGradedWebhook::class, $broken);

        $this->send($this->graded())
            ->assertStatus(503)
            ->assertJson(['status' => false, 'reason' => 'retry_later']);
    }

    public function test_the_failure_path_is_not_reachable_without_a_signature(): void
    {
        // Verification comes first. A caller who cannot sign must not be able
        // to reach the handler at all, 503 or otherwise.
        $broken = Mockery::mock(PickGradedWebhook::class);
        $broken->shouldReceive('verify')->andReturn(false);
        $broken->shouldReceive('handle')->never();
        $this->app->instance(PickGradedWebhook::class, $broken);

        $this->send($this->graded())->assertStatus(401);
    }
}
