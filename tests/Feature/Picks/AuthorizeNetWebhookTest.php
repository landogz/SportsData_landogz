<?php

namespace Tests\Feature\Picks;

use App\Models\Picks\PicksOrder;

/**
 * The endpoint Authorize.Net posts to.
 *
 * Two rules are being protected here, and they pull in opposite directions.
 *
 * An unsigned request must be refused, because the URL is public and the
 * signature is the only thing separating Authorize.Net from someone marking
 * their own order paid.
 *
 * Everything that IS signed must answer 200 — duplicates, events we do not
 * handle, transactions we have never heard of, unparseable bodies. Not out of
 * politeness: Authorize.Net reads anything other than a literal 200 as a
 * failed delivery, retries ten times, and then marks the webhook INACTIVE with
 * no documented way to turn it back on. A single 4xx on one odd notification
 * would take the endpoint down for every captured and refunded payment after
 * it, and we would find out from the accounting.
 *
 * So "a strange event returns 200" is not a lax assertion. It is the one that
 * keeps the endpoint alive.
 */
class AuthorizeNetWebhookTest extends PicksDatabaseTestCase
{
    private const URL = '/api/v1/picks/webhooks/authorizenet';

    private const KEY = 'A1B2C3D4E5F60718293A4B5C6D7E8F90';

    protected function setUp(): void
    {
        parent::setUp();
        config(['authorizenet.signature_key' => self::KEY]);
    }

    /** Post a body with a signature Authorize.Net's own SDK would produce. */
    private function send(string $body, ?string $signature = null)
    {
        $signature ??= hash_hmac('sha512', $body, self::KEY);

        return $this->call(
            'POST',
            self::URL,
            [],
            [],
            [],
            ['HTTP_X_ANET_SIGNATURE' => $signature, 'CONTENT_TYPE' => 'application/json'],
            $body
        );
    }

    private function event(string $type, string $transactionId, string $notificationId = 'n-1'): string
    {
        return json_encode([
            'notificationId' => $notificationId,
            'eventType' => $type,
            'payload' => ['id' => $transactionId, 'entityName' => 'transaction'],
        ]);
    }

    private function order(string $status, string $txn = 'txn-1'): PicksOrder
    {
        return PicksOrder::create([
            'order_ref' => 'SD-1',
            'cart_ref' => 'CART-1',
            'member_ref' => 'm-1',
            'pick_id' => 1,
            'purchase_type' => 'PAW',
            'status' => $status,
            'amount_cents' => 2500,
            'currency' => 'USD',
            'gateway' => 'authorizenet',
            'gateway_transaction_id' => $txn,
            'channel' => 'card',
            'bought_at' => now(),
            'meta' => [],
        ]);
    }

    // -----------------------------------------------------------------
    // Nothing unsigned gets in
    // -----------------------------------------------------------------

    public function test_a_bad_signature_is_refused_and_changes_nothing(): void
    {
        $order = $this->order(PicksOrder::STATUS_AUTHORIZED);
        $body = $this->event('net.authorize.payment.authcapture.created', 'txn-1');

        $this->send($body, str_repeat('0', 128))->assertStatus(401);

        // The whole point. Anyone can post here.
        $this->assertSame(PicksOrder::STATUS_AUTHORIZED, $order->fresh()->status);
    }

    public function test_a_missing_signature_is_refused(): void
    {
        $body = $this->event('net.authorize.payment.authcapture.created', 'txn-1');

        $this->call('POST', self::URL, [], [], [], ['CONTENT_TYPE' => 'application/json'], $body)
            ->assertStatus(401);
    }

    public function test_a_signature_over_different_bytes_is_refused(): void
    {
        // Re-encoding a decoded payload changes key order and whitespace, so
        // the signature has to be computed over the bytes as sent.
        $signed = $this->event('net.authorize.payment.authcapture.created', 'txn-1');
        $sent = str_replace('txn-1', 'txn-2', $signed);

        $this->send($sent, hash_hmac('sha512', $signed, self::KEY))->assertStatus(401);
    }

    public function test_nothing_is_accepted_when_no_signature_key_is_configured(): void
    {
        config(['authorizenet.signature_key' => '']);
        $body = $this->event('net.authorize.payment.authcapture.created', 'txn-1');

        $this->send($body)->assertStatus(401);
    }

    // -----------------------------------------------------------------
    // Everything signed answers 200
    // -----------------------------------------------------------------

    /**
     * The rule, over every odd shape a real delivery has taken or could take.
     * Any one of these answered with a 4xx spends one of the ten attempts
     * that end in the endpoint being switched off for good.
     *
     * @dataProvider oddButSigned
     */
    public function test_anything_signed_is_acknowledged(string $body): void
    {
        $this->send($body)->assertStatus(200);
    }

    public static function oddButSigned(): array
    {
        return [
            'not json at all' => ['this is not json'],
            'empty body' => [''],
            'json but not an object' => ['"a string"'],
            'json null' => ['null'],
            'empty object' => ['{}'],
            'no payload' => ['{"eventType":"net.authorize.payment.void.created"}'],
            'payload without id' => ['{"eventType":"net.authorize.payment.void.created","payload":{}}'],
            'unknown event type' => ['{"eventType":"net.authorize.customer.created","payload":{"id":"txn-9"}}'],
            'transaction we never saw' => ['{"eventType":"net.authorize.payment.refund.created","payload":{"id":"nope"}}'],
            'nonsense event type' => ['{"eventType":"¯\\_(ツ)_/¯","payload":{"id":"txn-9"}}'],
        ];
    }

    public function test_an_unparseable_body_says_why_without_failing(): void
    {
        $this->send('{ broken')
            ->assertStatus(200)
            ->assertJson(['status' => false, 'reason' => 'unparseable']);
    }

    // -----------------------------------------------------------------
    // What it actually applies
    // -----------------------------------------------------------------

    public function test_a_capture_notification_captures_the_order(): void
    {
        $order = $this->order(PicksOrder::STATUS_AUTHORIZED);

        $this->send($this->event('net.authorize.payment.authcapture.created', 'txn-1'))
            ->assertStatus(200)
            ->assertJson(['status' => true, 'reason' => 'applied']);

        $fresh = $order->fresh();
        $this->assertSame(PicksOrder::STATUS_CAPTURED, $fresh->status);
        $this->assertNotNull($fresh->captured_at);
    }

    public function test_a_void_notification_voids_the_order(): void
    {
        $order = $this->order(PicksOrder::STATUS_AUTHORIZED);

        $this->send($this->event('net.authorize.payment.void.created', 'txn-1'))->assertStatus(200);

        $this->assertSame(PicksOrder::STATUS_VOIDED, $order->fresh()->status);
    }

    public function test_a_refund_notification_is_recorded_even_though_we_never_issue_one(): void
    {
        // Prepaid is final sale and there is no refund path in the gateway
        // wrapper, but a refund can still be issued by hand in the portal.
        // The order has to reflect that.
        $order = $this->order(PicksOrder::STATUS_CAPTURED);

        $this->send($this->event('net.authorize.payment.refund.created', 'txn-1'))->assertStatus(200);

        $this->assertSame(PicksOrder::STATUS_REFUNDED, $order->fresh()->status);
    }

    // -----------------------------------------------------------------
    // Repeats and out-of-order delivery
    // -----------------------------------------------------------------

    public function test_the_same_notification_twice_is_applied_once(): void
    {
        $order = $this->order(PicksOrder::STATUS_AUTHORIZED);
        $body = $this->event('net.authorize.payment.void.created', 'txn-1', 'n-dupe');

        $this->send($body)->assertJson(['reason' => 'applied']);
        $this->send($body)->assertStatus(200)->assertJson(['reason' => 'duplicate']);

        $this->assertSame(PicksOrder::STATUS_VOIDED, $order->fresh()->status);
    }

    public function test_a_late_authorization_does_not_drag_a_capture_backwards(): void
    {
        // Notifications arrive out of order. An authorization that shows up
        // after its own capture must not un-capture the order.
        $order = $this->order(PicksOrder::STATUS_CAPTURED);

        $this->send($this->event('net.authorize.payment.authorization.created', 'txn-1', 'n-late'))
            ->assertStatus(200);

        $this->assertSame(PicksOrder::STATUS_CAPTURED, $order->fresh()->status);
    }

    public function test_a_refunded_order_is_terminal(): void
    {
        $order = $this->order(PicksOrder::STATUS_REFUNDED);

        $this->send($this->event('net.authorize.payment.authcapture.created', 'txn-1', 'n-late'))
            ->assertStatus(200);

        $this->assertSame(PicksOrder::STATUS_REFUNDED, $order->fresh()->status);
    }

    public function test_an_unknown_transaction_touches_no_order(): void
    {
        $order = $this->order(PicksOrder::STATUS_AUTHORIZED, 'txn-1');

        $this->send($this->event('net.authorize.payment.refund.created', 'txn-elsewhere'))
            ->assertStatus(200)
            ->assertJson(['reason' => 'unknown_transaction']);

        $this->assertSame(PicksOrder::STATUS_AUTHORIZED, $order->fresh()->status);
    }
}
