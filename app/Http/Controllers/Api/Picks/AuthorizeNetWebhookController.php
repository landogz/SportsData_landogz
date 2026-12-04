<?php

namespace App\Http\Controllers\Api\Picks;

use App\Http\Controllers\Controller;
use App\Services\Payments\AuthorizeNetWebhook;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Where Authorize.Net posts transaction notifications.
 *
 * Public by necessity — it is called server-to-server with no session — and
 * therefore treated as hostile until the Signature Key says otherwise. The raw
 * body is verified before it is parsed.
 *
 * Answers 200 to every request whose signature verifies — duplicates, events
 * it does not handle, and malformed ones included.
 *
 * That is not politeness, it is self-preservation. Authorize.Net treats
 * anything other than a literal 200 as a failed delivery and retries on a
 * fixed schedule: three times at three minutes, three more at eight hours,
 * four more at 48 hours. When those run out it marks the webhook INACTIVE and
 * stops sending — and there is no documented way to reactivate it. One
 * malformed notification answered with a 4xx would therefore take the endpoint
 * down for every event afterwards, captures and refunds included.
 *
 * Retrying cannot help a request that is already authenticated: the same bytes
 * would simply arrive again. So anything signed is acknowledged and recorded,
 * and the log is where anomalies are found.
 *
 * A bad signature is the one exception, and stays a 401. If that is happening
 * because the Signature Key is wrong, being deactivated is the correct
 * outcome — far better than accepting unverified instructions about money.
 */
class AuthorizeNetWebhookController extends Controller
{
    public function __construct(
        private AuthorizeNetWebhook $webhook
    ) {}

    public function handle(Request $request): JsonResponse
    {
        // getContent() is the bytes as sent. Anything re-encoded from a decoded
        // array will not match the signature.
        $raw = $request->getContent();

        if (! $this->webhook->verify($raw, $request->header('X-ANET-Signature'))) {
            Log::warning('anet.webhook_bad_signature', [
                'ip' => $request->ip(),
                'bytes' => strlen($raw),
                'had_header' => $request->hasHeader('X-ANET-Signature'),
            ]);

            // 401 and nothing else. No detail about why, and the body is never
            // parsed — an unsigned caller learns nothing from us.
            return response()->json(['status' => false], 401);
        }

        $event = json_decode($raw, true);

        if (! is_array($event)) {
            // Signed but malformed, which should never happen. Acknowledged
            // anyway: the retry would carry the same unparseable bytes and
            // only spend one of the ten attempts that end in deactivation.
            Log::warning('anet.webhook_unparseable', ['bytes' => strlen($raw)]);

            return response()->json(['status' => false, 'reason' => 'unparseable'], 200);
        }

        $result = $this->webhook->handle($event);

        if (! $result['handled']) {
            // Today this is only a notification with no payload.id — a
            // non-transaction event such as a customer or subscription
            // notification. Nothing to apply, and nothing a retry would fix.
            Log::warning('anet.webhook_not_applied', [
                'reason' => $result['reason'],
                'event_type' => $event['eventType'] ?? null,
            ]);
        }

        return response()->json([
            'status' => $result['handled'],
            'reason' => $result['reason'],
        ], 200);
    }
}
