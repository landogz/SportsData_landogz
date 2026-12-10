<?php

namespace App\Services\Picks;

use App\Models\Picks\PicksOrder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Receives `pick.graded` from the Experts app.
 *
 * Grading happens there, not here, so this is how we learn a play finished
 * without waiting for the next poll. What it does NOT do is move money: it
 * records the outcome against the order and answers quickly. Settlement stays
 * with picks:collect-paw, which is the one place a card is captured or a hold
 * released.
 *
 * That separation is deliberate. The sender's timeout is 15 seconds and it
 * retries a non-2xx, so a gateway call inline would risk charging a card in a
 * request that the other side has already given up on — and then charging it
 * again on the retry.
 *
 * Delivery shape, from Admin::send_graded_webhooks():
 *
 *   POST <webhook_url>
 *   X-SD-TIMESTAMP: <unix seconds>
 *   X-SD-SIGNATURE: hash_hmac('sha256', ts "\n" POST "\n" rawBody, signing_secret)
 *   X-SD-EVENT:     pick.graded
 *
 *   { "event": "pick.graded", "order_ref": "...", "member_ref": "...",
 *     "pick_id": 1700, "outcome_wl": "WIN", "score": "27-24",
 *     "graded_at": "...", "billable": true }
 *
 * The same secret signs both directions, so one value in
 * PICKS_STOREFRONT_SIGNING_SECRET covers this and the calls we make outbound.
 */
class PickGradedWebhook
{
    /** Their inbound guard allows 300s; mirror it rather than invent a window. */
    private const SKEW_SECONDS = 300;

    /** Long enough to cover their retry schedule (8 attempts, ~4 hours). */
    private const SEEN_TTL_HOURS = 12;

    /**
     * True only for a signature this secret can produce over these exact bytes.
     *
     * An EMPTY signature is rejected, and that is not a formality.
     * send_graded_webhooks() looks the secret up by target_url
     * (`api_keys.webhook_url`), and on a miss — a trailing slash, a scheme
     * difference, a key deactivated after the event was queued — it sends the
     * event anyway with `X-SD-SIGNATURE: ''`. An unsigned pick.graded is an
     * unauthenticated instruction about money, and arriving at the right URL is
     * not authentication.
     */
    public function verify(string $rawBody, ?string $signature, ?string $timestamp): bool
    {
        $secret = (string) config('picks.storefront_signing_secret', '');

        if ($secret === '' || $signature === null || trim($signature) === '') {
            return false;
        }

        if ($timestamp === null || ! ctype_digit(trim($timestamp))) {
            return false;
        }

        if (abs(time() - (int) trim($timestamp)) > self::SKEW_SECONDS) {
            return false;
        }

        $expected = hash_hmac('sha256', trim($timestamp)."\nPOST\n".$rawBody, $secret);

        return hash_equals(strtolower($expected), strtolower(trim($signature)));
    }

    /**
     * Record a verified event.
     *
     * @param  array<string, mixed>  $event
     * @return array{handled: bool, reason: string, orders: int}
     */
    public function handle(array $event): array
    {
        $type = (string) ($event['event'] ?? '');

        if ($type !== 'pick.graded') {
            Log::info('picks.graded_webhook_ignored', ['event' => $type]);

            return ['handled' => true, 'reason' => 'unhandled_event', 'orders' => 0];
        }

        $orderRef = trim((string) ($event['order_ref'] ?? ''));
        $pickId = isset($event['pick_id']) ? (string) $event['pick_id'] : '';
        $outcome = strtoupper(trim((string) ($event['outcome_wl'] ?? '')));

        if ($orderRef === '' && $pickId === '') {
            return ['handled' => false, 'reason' => 'no_subject', 'orders' => 0];
        }

        // Retries resend the same payload, and a multi-leg ticket raises one
        // event per leg, so the same order can be told about several times.
        // Their uq_dedupe stops a grade being QUEUED twice; it does nothing
        // about the same event being DELIVERED twice.
        $fingerprint = sha1($orderRef.'|'.$pickId.'|'.$outcome);
        $cacheKey = 'picks:graded:'.$fingerprint;

        if (Cache::has($cacheKey)) {
            return ['handled' => true, 'reason' => 'duplicate', 'orders' => 0];
        }

        $orders = $this->ordersFor($orderRef, $pickId);

        if ($orders->isEmpty()) {
            // Could be an order that predates card payments, one whose
            // record_purchase never landed, or another consumer of that
            // account. A retry cannot conjure the row, so acknowledge it.
            Log::warning('picks.graded_webhook_unknown_order', [
                'order_ref' => $orderRef,
                'pick_id' => $pickId,
            ]);
            Cache::put($cacheKey, true, now()->addHours(self::SEEN_TTL_HOURS));

            return ['handled' => true, 'reason' => 'unknown_order', 'orders' => 0];
        }

        $recorded = 0;
        foreach ($orders as $order) {
            // Only a live hold is worth annotating. A captured, voided,
            // refunded or failed order is already resolved, and an event
            // arriving late must not look like new information.
            if ($order->status !== PicksOrder::STATUS_AUTHORIZED) {
                continue;
            }

            $order->update([
                'meta' => array_merge((array) $order->meta, [
                    'graded' => [
                        'outcome_wl' => $outcome,
                        'score' => (string) ($event['score'] ?? ''),
                        'billable' => (bool) ($event['billable'] ?? false),
                        'graded_at' => (string) ($event['graded_at'] ?? ''),
                        'received_at' => now('America/New_York')->toDateTimeString(),
                        'leg_pick_id' => $pickId,
                    ],
                ]),
            ]);
            $recorded++;
        }

        Cache::put($cacheKey, true, now()->addHours(self::SEEN_TTL_HOURS));

        Log::info('picks.graded_webhook_recorded', [
            'order_ref' => $orderRef,
            'pick_id' => $pickId,
            'outcome' => $outcome,
            'billable' => (bool) ($event['billable'] ?? false),
            'orders_recorded' => $recorded,
        ]);

        return ['handled' => true, 'reason' => 'recorded', 'orders' => $recorded];
    }

    /**
     * The orders an event concerns.
     *
     * order_ref is the authority: it is ours, we sent it upstream with the
     * sale, and it survives a pick dropping out of the catalogue. pick_id is
     * the fallback for an event that carries no order_ref, and is matched only
     * against holds — never against a settled order, which could belong to a
     * different sale of the same pick.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, PicksOrder>
     */
    private function ordersFor(string $orderRef, string $pickId)
    {
        if ($orderRef !== '') {
            $byRef = PicksOrder::where('order_ref', $orderRef)->get();

            if ($byRef->isNotEmpty()) {
                return $byRef;
            }
        }

        if ($pickId !== '') {
            return PicksOrder::where('pick_id', $pickId)
                ->where('purchase_type', 'PAW')
                ->where('status', PicksOrder::STATUS_AUTHORIZED)
                ->get();
        }

        return PicksOrder::whereRaw('1 = 0')->get();
    }
}
