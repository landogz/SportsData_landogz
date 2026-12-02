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
 * Answers 200 for anything it has dealt with, including duplicates and events
 * it does not handle, because Authorize.Net retries any non-2xx until it gives
 * up and disables the endpoint.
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
            Log::warning('anet.webhook_unparseable', ['bytes' => strlen($raw)]);

            // Signed but malformed. 400 rather than 200: a retry of valid JSON
            // would be welcome, and this should never happen.
            return response()->json(['status' => false], 400);
        }

        $result = $this->webhook->handle($event);

        return response()->json([
            'status' => $result['handled'],
            'reason' => $result['reason'],
        ], $result['handled'] ? 200 : 422);
    }
}
