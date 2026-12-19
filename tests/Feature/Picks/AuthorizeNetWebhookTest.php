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

    /**
     * A notification as Authorize.Net sends it.
     *
     * responseCode defaults to 1 (approved) because that is what a real
     * payment carries. Pass 2 for a decline, or null to leave the field out
     * entirely — both are refused for anything that would grant access.
     *
     * @param  int|null  $responseCode  1 approved · 2 declined · 3 error · 4 held
     */
    private function event(
        string $type,
        string $transactionId,
        string $notificationId = 'n-1',
        ?int $responseCode = 1
    ): string {
        $payload = ['id' => $transactionId, 'entityName' => 'transaction'];

        if ($responseCode !== null) {
            $payload['responseCode'] = $responseCode;
        }

        return json_encode([
            'notificationId' => $notificationId,
            'eventType' => $type,
            'payload' => $payload,
        ]);
    }

    private function order(string $status, string $txn = 'txn-1', string $orderRef = 'SD-1'): PicksOrder
    {
        return PicksOrder::create([
            'order_ref' => $orderRef,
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

    // -----------------------------------------------------------------
    // The event type is not the outcome
    //
    // Reported by Eric, 2026-12-18, reviewing the Picks MR. The handler read
    // eventType and nothing else, and mayMoveTo() allowed failed -> captured.
    // Authorize.Net sends authcapture.created for a transaction its fraud
    // filter declined, with responseCode 2 and a real transaction id, so a
    // declined card unlocked the pick.
    // -----------------------------------------------------------------

    public function test_a_declined_capture_does_not_unlock_the_pick(): void
    {
        $order = $this->order(PicksOrder::STATUS_PENDING);

        // The exact shape Eric described: the "created" event, a real
        // transaction id, and responseCode 2 for an FDS/AVS decline.
        $body = $this->event('net.authorize.payment.authcapture.created', 'txn-1', 'n-1', 2);

        $this->send($body)->assertOk();

        $this->assertSame(
            PicksOrder::STATUS_PENDING,
            $order->fresh()->status,
            'A declined payment must never move an order to captured.'
        );
    }

    public function test_a_declined_authorization_does_not_authorize(): void
    {
        $order = $this->order(PicksOrder::STATUS_PENDING);
        $body = $this->event('net.authorize.payment.authorization.created', 'txn-1', 'n-1', 2);

        $this->send($body)->assertOk();

        $this->assertSame(PicksOrder::STATUS_PENDING, $order->fresh()->status);
    }

    /** 3 is a gateway error and 4 is held for review. Neither is money taken. */
    public function test_only_response_code_one_is_treated_as_paid(): void
    {
        foreach ([2, 3, 4] as $code) {
            $order = $this->order(PicksOrder::STATUS_PENDING, 'txn-'.$code, 'SD-'.$code);
            $body = $this->event(
                'net.authorize.payment.authcapture.created',
                'txn-'.$code,
                'n-'.$code,
                $code
            );

            $this->send($body)->assertOk();

            $this->assertSame(
                PicksOrder::STATUS_PENDING,
                $order->fresh()->status,
                'responseCode '.$code.' is not an approval.'
            );
        }
    }

    /**
     * No code at all cannot grant access either.
     *
     * Missing a real payment is recoverable - the row stays pending and
     * reconcile lists it. Granting an unpaid one is not.
     */
    public function test_a_capture_with_no_response_code_is_not_applied(): void
    {
        $order = $this->order(PicksOrder::STATUS_PENDING);
        $body = $this->event('net.authorize.payment.authcapture.created', 'txn-1', 'n-1', null);

        $this->send($body)->assertOk();

        $this->assertSame(PicksOrder::STATUS_PENDING, $order->fresh()->status);
    }

    /**
     * A void with no code still applies.
     *
     * Voids and refunds take access away. They cannot hand anything out, so
     * holding them back for a missing field would only strand an order in a
     * paid state after the money had gone.
     */
    public function test_a_void_with_no_response_code_still_applies(): void
    {
        $order = $this->order(PicksOrder::STATUS_AUTHORIZED);
        $body = $this->event('net.authorize.payment.void.created', 'txn-1', 'n-1', null);

        $this->send($body)->assertOk();

        $this->assertSame(PicksOrder::STATUS_VOIDED, $order->fresh()->status);
    }

    /** A failed order is never revived, even by a perfectly approved capture. */
    public function test_a_failed_order_cannot_be_captured_by_a_webhook(): void
    {
        $order = $this->order(PicksOrder::STATUS_FAILED);
        $body = $this->event('net.authorize.payment.authcapture.created', 'txn-1');

        $this->send($body)->assertOk();

        $this->assertSame(
            PicksOrder::STATUS_FAILED,
            $order->fresh()->status,
            'failed -> captured was the second half of the exploit.'
        );
    }

    public function test_a_failed_order_cannot_be_authorized_by_a_webhook(): void
    {
        $order = $this->order(PicksOrder::STATUS_FAILED);
        $body = $this->event('net.authorize.payment.authorization.created', 'txn-1');

        $this->send($body)->assertOk();

        $this->assertSame(PicksOrder::STATUS_FAILED, $order->fresh()->status);
    }

    /** The good path still works - this is a narrowing, not a wall. */
    public function test_an_approved_capture_still_captures(): void
    {
        $order = $this->order(PicksOrder::STATUS_PENDING);
        $body = $this->event('net.authorize.payment.authcapture.created', 'txn-1', 'n-1', 1);

        $this->send($body)->assertOk();

        $this->assertSame(PicksOrder::STATUS_CAPTURED, $order->fresh()->status);
    }

    // -----------------------------------------------------------------
    // Held for review
    //
    // Raised by Eric, 2026-12-19, as a consequence of making `failed`
    // terminal: a held transaction (responseCode 4) was marked failed by
    // checkout, so the reviewer's later approval could never be applied and
    // the buyer was charged with no pick. Checkout now leaves it pending and
    // these events resolve it.
    // -----------------------------------------------------------------

    public function test_an_approved_review_captures_a_held_sale(): void
    {
        $order = $this->order(PicksOrder::STATUS_PENDING);
        $order->update(['purchase_type' => 'PREPAID']);

        $this->send($this->event('net.authorize.payment.fraud.approved', 'txn-1'))->assertOk();

        $this->assertSame(PicksOrder::STATUS_CAPTURED, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->captured_at);
    }

    /** A held PAW hold becomes authorized, not captured - the money comes later. */
    public function test_an_approved_review_only_authorizes_a_held_paw(): void
    {
        $order = $this->order(PicksOrder::STATUS_PENDING);
        $order->update(['purchase_type' => 'PAW']);

        $this->send($this->event('net.authorize.payment.fraud.approved', 'txn-1'))->assertOk();

        $this->assertSame(
            PicksOrder::STATUS_AUTHORIZED,
            $order->fresh()->status,
            'Capturing a PAW hold at review time would take the money before the game.'
        );
    }

    /** The event name is the outcome for a review, so a missing code is fine here. */
    public function test_an_approved_review_applies_without_a_response_code(): void
    {
        $order = $this->order(PicksOrder::STATUS_PENDING);
        $order->update(['purchase_type' => 'PREPAID']);

        $body = $this->event('net.authorize.payment.fraud.approved', 'txn-1', 'n-1', null);
        $this->send($body)->assertOk();

        $this->assertSame(PicksOrder::STATUS_CAPTURED, $order->fresh()->status);
    }

    /** But a code that contradicts the name still wins. */
    public function test_an_approved_review_carrying_a_decline_code_is_refused(): void
    {
        $order = $this->order(PicksOrder::STATUS_PENDING);

        $body = $this->event('net.authorize.payment.fraud.approved', 'txn-1', 'n-1', 2);
        $this->send($body)->assertOk();

        $this->assertSame(PicksOrder::STATUS_PENDING, $order->fresh()->status);
    }

    public function test_a_declined_review_fails_the_order(): void
    {
        $order = $this->order(PicksOrder::STATUS_PENDING);

        $this->send($this->event('net.authorize.payment.fraud.declined', 'txn-1'))->assertOk();

        $this->assertSame(PicksOrder::STATUS_FAILED, $order->fresh()->status);
    }

    /** Held itself changes nothing: checkout already left the row pending. */
    public function test_a_held_notification_leaves_the_order_pending(): void
    {
        $order = $this->order(PicksOrder::STATUS_PENDING);

        $this->send($this->event('net.authorize.payment.fraud.held', 'txn-1'))->assertOk();

        $this->assertSame(PicksOrder::STATUS_PENDING, $order->fresh()->status);
    }

    /**
     * A review decision never overrules a person.
     *
     * If somebody resolved the order by hand in the portal, their call stands
     * - they had the portal in front of them and this code did not.
     */
    public function test_a_review_decision_does_not_touch_an_already_resolved_order(): void
    {
        $order = $this->order(PicksOrder::STATUS_CAPTURED);

        $this->send($this->event('net.authorize.payment.fraud.declined', 'txn-1'))->assertOk();

        $this->assertSame(PicksOrder::STATUS_CAPTURED, $order->fresh()->status);
    }
}
