<?php

namespace App\Http\Controllers\Api\Picks;

use App\Http\Controllers\Controller;
use App\Services\Picks\PickGradedWebhook;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Where the Experts app posts `pick.graded`.
 *
 * Public by necessity — server-to-server, no session — and so treated as
 * hostile until the shared signing secret says otherwise. The raw body is
 * verified before it is parsed.
 *
 * Response codes are chosen around how that sender behaves
 * (Admin::send_graded_webhooks): any 2xx marks the event delivered, anything
 * else is retried 8 times with exponential backoff over roughly 4 hours and
 * then abandoned. Abandonment loses that event — `uq_dedupe` means re-grading
 * cannot queue it again — but it does NOT disable the endpoint, so a retry is
 * worth asking for when one might actually succeed.
 *
 *   2xx  anything settled by this request, duplicates and unknown orders
 *        included: the same payload would arrive again and change nothing.
 *   503  an unexpected failure on our side. A retry is exactly what we want,
 *        and their backoff gives us about four hours to recover.
 *   401  unverified. Never anything else, and never a hint as to why.
 *
 * This is the opposite trade-off to the Authorize.Net receiver, which must
 * answer 200 to everything signed because its sender deactivates an endpoint
 * that keeps failing.
 */
class PickGradedWebhookController extends Controller
{
    public function __construct(
        private PickGradedWebhook $webhook
    ) {}

    public function handle(Request $request): JsonResponse
    {
        // The bytes as sent. Anything re-encoded from a decoded array will not
        // match the signature.
        $raw = $request->getContent();

        if (! $this->webhook->verify(
            $raw,
            $request->header('X-SD-SIGNATURE'),
            $request->header('X-SD-TIMESTAMP')
        )) {
            Log::warning('picks.graded_webhook_rejected', [
                'ip' => $request->ip(),
                'bytes' => strlen($raw),
                'had_signature' => $request->hasHeader('X-SD-SIGNATURE'),
                'signature_empty' => trim((string) $request->header('X-SD-SIGNATURE')) === '',
                'event' => $request->header('X-SD-EVENT'),
            ]);

            return response()->json(['status' => false], 401);
        }

        $event = json_decode($raw, true);

        if (! is_array($event)) {
            Log::warning('picks.graded_webhook_unparseable', ['bytes' => strlen($raw)]);

            return response()->json(['status' => false, 'reason' => 'unparseable'], 200);
        }

        try {
            $result = $this->webhook->handle($event);
        } catch (\Throwable $e) {
            // Ours to fix, not theirs to stop sending. Ask for the retry.
            Log::error('picks.graded_webhook_failed', [
                'order_ref' => $event['order_ref'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['status' => false, 'reason' => 'retry_later'], 503);
        }

        if (! $result['handled']) {
            Log::warning('picks.graded_webhook_not_recorded', [
                'reason' => $result['reason'],
                'order_ref' => $event['order_ref'] ?? null,
            ]);
        }

        return response()->json([
            'status' => $result['handled'],
            'reason' => $result['reason'],
            'orders' => $result['orders'],
        ], 200);
    }
}
