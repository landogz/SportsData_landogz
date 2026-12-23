<?php

namespace App\Services\Payments;

use App\Models\Picks\PicksOrder;
use App\Services\Picks\OrderCloseoutService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Authorize.Net's own account of what happened, which is the account we trust.
 *
 * The charge response the browser waits on can be lost — a dropped connection,
 * a timeout, a closed laptop — while the money moved anyway. The webhook is how
 * we find out regardless, so an order reaches its real state even when nobody
 * was watching.
 *
 * Every request is verified against the Signature Key before a single field is
 * read. An unverified body is discarded, not parsed: the endpoint is public, so
 * anyone can post to it, and the signature is the only thing separating
 * Authorize.Net from someone marking their own order paid.
 */
class AuthorizeNetWebhook
{
    public function __construct(private OrderCloseoutService $closeout)
    {
    }

    /** How long a notification id is remembered, to swallow repeat deliveries. */
    private const SEEN_TTL_HOURS = 72;

    /**
     * Authorize.Net's transaction response codes.
     *
     *   1 approved · 2 declined · 3 error · 4 held for review
     *
     * Only 1 means money moved. A decline still carries a transaction id and
     * still arrives as a "created" event, so the event type alone says
     * nothing about whether the charge succeeded.
     */
    private const RESPONSE_APPROVED = 1;

    /** Statuses that hand the buyer their picks. These need proof of payment. */
    private const GRANTING = [
        PicksOrder::STATUS_AUTHORIZED,
        PicksOrder::STATUS_CAPTURED,
    ];

    /**
     * Event types we act on. Anything else is acknowledged and ignored —
     * refusing unknown events would make Authorize.Net retry them forever.
     */
    private const HANDLED = [
        'net.authorize.payment.authorization.created' => PicksOrder::STATUS_AUTHORIZED,
        'net.authorize.payment.authcapture.created' => PicksOrder::STATUS_CAPTURED,
        'net.authorize.payment.priorAuthCapture.created' => PicksOrder::STATUS_CAPTURED,
        'net.authorize.payment.void.created' => PicksOrder::STATUS_VOIDED,
        'net.authorize.payment.refund.created' => PicksOrder::STATUS_REFUNDED,
    ];

    /**
     * A reviewer's decision on a held transaction.
     *
     * These are not in HANDLED because fraud.approved has no fixed target: a
     * held PAW authorisation becomes `authorized`, a held sale becomes
     * `captured`. The order itself says which, so the status is derived per
     * row in applyFraudApproval().
     *
     * Requested by Eric, 2026-12-19, as the other half of leaving
     * held_for_review pending - without these, a held order stays pending
     * until somebody notices it.
     */
    private const FRAUD_APPROVED = 'net.authorize.payment.fraud.approved';

    private const FRAUD_DECLINED = 'net.authorize.payment.fraud.declined';

    /** Held for review. Recorded, but changes nothing: the row is already pending. */
    private const FRAUD_HELD = 'net.authorize.payment.fraud.held';

    /**
     * Is this really from Authorize.Net?
     *
     * HMAC-SHA512 of the RAW body under the Signature Key, compared in constant
     * time. The raw body matters: re-encoding a decoded payload changes key
     * order and whitespace, and the signature no longer matches.
     *
     * Authorize.Net's own SDK uses the Signature Key as an ASCII string, while
     * much of their documentation describes it as hex to be decoded first.
     * Deliveries in the wild have been seen both ways, so both are computed and
     * either is accepted. The secret is identical in both cases, so this widens
     * the valid signature space from one value to two out of 2^512 — no
     * meaningful loss. Once a real delivery confirms which form this account
     * sends, drop the other.
     */
    public function verify(string $rawBody, ?string $headerValue): bool
    {
        $key = (string) config('authorizenet.signature_key');

        if ($key === '' || $headerValue === null || $headerValue === '') {
            return false;
        }

        // Header looks like "sha512=ABC123...".
        $provided = trim(substr($headerValue, strpos($headerValue, '=') === false ? 0 : strpos($headerValue, '=') + 1));

        // Keyed by which reading of the Signature Key produced them.
        // Authorize.Net's documentation does not say whether the key is used as
        // its ASCII characters or hex-decoded to bytes first, and community
        // reports disagree, so both are accepted until a real delivery settles
        // it. Accepting two forms doubles the signature space we honour, so it
        // is a stopgap: the winning form is logged precisely so that it can be
        // ended. Once one real notification has verified, keep that form, drop
        // the other, and record which in config/authorizenet.php.
        $candidates = ['ascii' => hash_hmac('sha512', $rawBody, $key)];

        if (preg_match('/^[0-9a-fA-F]+$/', $key) && strlen($key) % 2 === 0) {
            $binary = hex2bin($key);
            if ($binary !== false) {
                $candidates['hex_decoded'] = hash_hmac('sha512', $rawBody, $binary);
            }
        }

        foreach ($candidates as $form => $expected) {
            if (hash_equals(strtolower($expected), strtolower($provided))) {
                // The form only. Never the key, never the signature, never the
                // body - this line exists to settle one open question, not to
                // become a place where secrets are written to disk.
                Log::info('anet.webhook_signature_verified', [
                    'key_form' => $form,
                    'forms_tried' => array_keys($candidates),
                ]);

                return true;
            }
        }

        return false;
    }

    /**
     * Apply a verified notification.
     *
     * @param  array<string, mixed>  $event
     * @return array{handled: bool, reason: string, orders: int}
     */
    public function handle(array $event): array
    {
        $notificationId = (string) ($event['notificationId'] ?? '');
        $type = (string) ($event['eventType'] ?? '');
        $transactionId = (string) ($event['payload']['id'] ?? '');

        if ($transactionId === '') {
            return ['handled' => false, 'reason' => 'no_transaction_id', 'orders' => 0];
        }

        // Authorize.Net retries until it gets a 2xx, so the same notification
        // can land several times. Replaying a refund or a void would be worse
        // than missing one.
        if ($notificationId !== '') {
            $cacheKey = 'anet:webhook:'.$notificationId;
            if (Cache::has($cacheKey)) {
                return ['handled' => true, 'reason' => 'duplicate', 'orders' => 0];
            }
            Cache::put($cacheKey, true, now()->addHours(self::SEEN_TTL_HOURS));
        }

        // ------------------------------------------------------------------
        // A reviewer's decision on a held transaction.
        //
        // Handled before HANDLED because the target status is not fixed by the
        // event - it depends on what the order was. Taken ahead of the
        // responseCode gate below too, and deliberately: for a *.created
        // event the name says only that a transaction was ATTEMPTED, which is
        // why the code has to be read. For a fraud decision the name IS the
        // outcome, and these arrive signed. A code that is present and not 1
        // still blocks it, so the narrower reading is kept wherever
        // Authorize.Net gives us one.
        //
        // NOTE: whether these payloads carry responseCode at all is not
        // confirmed against a real delivery. If they do, this can be tightened
        // to require 1 - see the open question in go-live-payments.md.
        // ------------------------------------------------------------------
        if ($type === self::FRAUD_HELD) {
            // Nothing to do: checkout already left the row pending. Recorded
            // so the review is visible in the log beside its resolution.
            Log::info('anet.webhook_fraud_held', ['transaction_id' => $transactionId]);

            return ['handled' => true, 'reason' => 'fraud_held', 'orders' => 0];
        }

        if ($type === self::FRAUD_APPROVED || $type === self::FRAUD_DECLINED) {
            $code = $event['payload']['responseCode'] ?? null;

            if ($code !== null && (int) $code !== self::RESPONSE_APPROVED && $type === self::FRAUD_APPROVED) {
                Log::warning('anet.webhook_fraud_approved_not_approved', [
                    'transaction_id' => $transactionId,
                    'response_code' => (int) $code,
                ]);

                return ['handled' => true, 'reason' => 'not_approved', 'orders' => 0];
            }

            return $this->applyFraudDecision($type, $transactionId);
        }

        if (! array_key_exists($type, self::HANDLED)) {
            // Acknowledged so it stops being retried, but recorded: an event we
            // do not handle today may be one we should.
            Log::info('anet.webhook_ignored', ['type' => $type, 'transaction_id' => $transactionId]);

            return ['handled' => true, 'reason' => 'unhandled_type', 'orders' => 0];
        }

        $status = self::HANDLED[$type];

        // ------------------------------------------------------------------
        // The event type is NOT the outcome.
        //
        // Authorize.Net sends authcapture.created for a transaction its fraud
        // filter declined (FDS/AVS), with responseCode 2 and a real
        // transaction id. Reading the type alone turned that into a captured
        // order, and the buyer owned the pick without paying for it.
        //
        // So: a code that is present and not 1 is never acted on, whatever
        // the event says. A code that is ABSENT may still release a void or a
        // refund - those take access away and cannot hand anything out - but
        // never a capture or an authorisation. An unexplained capture is left
        // alone and the order stays pending, where picks:reconcile-orders
        // lists it for somebody to check against the portal. Missing a real
        // payment is recoverable; granting an unpaid one is not.
        // ------------------------------------------------------------------
        $responseCode = $event['payload']['responseCode'] ?? null;
        $granting = in_array($status, self::GRANTING, true);

        if ($responseCode !== null && (int) $responseCode !== self::RESPONSE_APPROVED) {
            Log::warning('anet.webhook_not_approved', [
                'type' => $type,
                'transaction_id' => $transactionId,
                'response_code' => (int) $responseCode,
            ]);

            return ['handled' => true, 'reason' => 'not_approved', 'orders' => 0];
        }

        if ($responseCode === null && $granting) {
            Log::warning('anet.webhook_no_response_code', [
                'type' => $type,
                'transaction_id' => $transactionId,
            ]);

            return ['handled' => true, 'reason' => 'no_response_code', 'orders' => 0];
        }

        $orders = PicksOrder::where('gateway_transaction_id', $transactionId)->get();

        if ($orders->isEmpty()) {
            // A transaction we have no record of. Could be a refund issued by
            // hand in the portal, or another system sharing this account.
            // Worth seeing, not worth failing.
            Log::warning('anet.webhook_unknown_transaction', [
                'type' => $type,
                'transaction_id' => $transactionId,
            ]);

            return ['handled' => true, 'reason' => 'unknown_transaction', 'orders' => 0];
        }

        $changed = 0;
        foreach ($orders as $order) {
            if (! $this->mayMoveTo($order->status, $status)) {
                continue;
            }

            $order->update([
                'status' => $status,
                'captured_at' => $status === PicksOrder::STATUS_CAPTURED
                    ? ($order->captured_at ?? now())
                    : $order->captured_at,
                'meta' => array_merge((array) $order->meta, [
                    'last_webhook' => ['type' => $type, 'at' => now()->toIso8601String()],
                ]),
            ]);
            $changed++;
        }

        Log::info('anet.webhook_applied', [
            'type' => $type,
            'transaction_id' => $transactionId,
            'status' => $status,
            'orders_changed' => $changed,
        ]);

        return ['handled' => true, 'reason' => 'applied', 'orders' => $changed];
    }

    /**
     * Apply a reviewer's decision to the orders on a held transaction.
     *
     * Only orders still PENDING are touched. A held transaction whose order
     * has since been resolved by hand in the portal is left exactly as the
     * person left it - their decision is better informed than this one.
     *
     * @return array{handled: bool, reason: string, orders: int}
     */
    private function applyFraudDecision(string $type, string $transactionId): array
    {
        $orders = PicksOrder::where('gateway_transaction_id', $transactionId)->get();

        if ($orders->isEmpty()) {
            Log::warning('anet.webhook_unknown_transaction', [
                'type' => $type,
                'transaction_id' => $transactionId,
            ]);

            return ['handled' => true, 'reason' => 'unknown_transaction', 'orders' => 0];
        }

        $approved = $type === self::FRAUD_APPROVED;
        $changed = 0;

        foreach ($orders as $order) {
            if ($order->status !== PicksOrder::STATUS_PENDING) {
                continue;
            }

            if (! $approved) {
                // Through the close-out path, so the tokens spent on this
                // cart go back. Writing `failed` here directly would leave
                // the member short the tokens and without the pick - the same
                // hole Eric found in --abandon.
                //
                // It closes the whole cart, so one pass settles every row;
                // the loop then finds the rest already failed and skips them.
                $this->closeout->closeOut($order, 'Declined after review.');
                $changed++;

                continue;
            }

            // A held PAW hold becomes authorized; a held sale becomes
            // captured. The order knows which it was - the event does not.
            $status = $order->purchase_type === 'PAW'
                ? PicksOrder::STATUS_AUTHORIZED
                : PicksOrder::STATUS_CAPTURED;

            $order->update([
                'status' => $status,
                'captured_at' => $status === PicksOrder::STATUS_CAPTURED
                    ? ($order->captured_at ?? now())
                    : $order->captured_at,
                'gateway_message' => 'Approved after review.',
                'meta' => array_merge((array) $order->meta, [
                    'last_webhook' => ['type' => $type, 'at' => now()->toIso8601String()],
                ]),
            ]);
            $changed++;
        }

        Log::info('anet.webhook_fraud_decision', [
            'type' => $type,
            'transaction_id' => $transactionId,
            'approved' => $approved,
            'orders_changed' => $changed,
        ]);

        return ['handled' => true, 'reason' => 'fraud_decision', 'orders' => $changed];
    }

    /**
     * Webhooks can arrive out of order, so a later-arriving earlier event must
     * not drag an order backwards — a refunded order does not become captured
     * again because the capture notification showed up second.
     */
    private function mayMoveTo(string $from, string $to): bool
    {
        if ($from === $to) {
            return false;
        }

        // Terminal states. Nothing reopens them.
        if (in_array($from, [PicksOrder::STATUS_REFUNDED, PicksOrder::STATUS_VOIDED], true)) {
            return false;
        }

        // A failed order is never revived by a webhook.
        //
        // This used to be allowed, so failed -> captured was reachable: a
        // declined charge that we had already recorded as failed could be
        // flipped to paid by a later notification. Combined with reading the
        // event type as the outcome, that was the whole exploit.
        //
        // The legitimate case this seems to block - a charge that really did
        // go through but whose reply we lost - is handled where it belongs.
        // CheckoutService no longer marks those failed at all; it leaves them
        // pending, which is both true and visible to picks:reconcile-orders.
        if ($from === PicksOrder::STATUS_FAILED) {
            Log::warning('anet.webhook_refused_on_failed_order', [
                'to' => $to,
            ]);

            return false;
        }

        // A capture cannot be undone by a later "authorized" notification.
        if ($from === PicksOrder::STATUS_CAPTURED && $to === PicksOrder::STATUS_AUTHORIZED) {
            return false;
        }

        return true;
    }
}
