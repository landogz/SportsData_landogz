<?php

namespace App\Http\Controllers\Api\Picks;

use App\Http\Controllers\Controller;
use App\Services\Picks\CheckoutService;
use App\Services\Picks\PicksEntitlementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * The checkout button posts here.
 *
 * It takes the cart and an Accept.js token — never a card number. If a request
 * to this endpoint ever carries a PAN, the front end has been changed wrongly
 * and the application's PCI scope has changed with it.
 */
class CheckoutController extends Controller
{
    public function __construct(
        private CheckoutService $checkout,
        // Not for entitlement here — only for memberRef(). What an order is
        // stamped with and what delivery looks orders up by have to be the
        // same string, so there is exactly one place that decides it. Derived
        // twice, a change to either would silently cut buyers off from picks
        // they had paid for.
        private PicksEntitlementService $entitlements
    ) {}

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            // Accept.js opaque data. Single use, expires in about 15 minutes.
            //
            // Not required on the token channel: a wallet that covers the cart
            // needs no card at all. If it turns out not to cover it, the
            // service answers card_needed rather than charging something the
            // member did not offer.
            'data_descriptor' => 'required_unless:channel,token|nullable|string|max:128',
            'data_value' => 'required_unless:channel,token|nullable|string|max:4096',
            'channel' => 'nullable|string|in:card,token',

            'items' => 'required|array|min:1|max:40',
            'items.*.pick_id' => 'nullable',
            'items.*.group_key' => 'nullable|string|max:64',
            'items.*.purchase_type' => 'required|string|in:PAW,PREPAID',
            // Advisory only — the server prices every line itself.
            'items.*.amount_cents' => 'nullable|integer|min:0',
            // The member's chosen mix: how much of each colour they are
            // willing to spend. Absent means no limit, which is the default
            // green-then-yellow-then-blue order. A cap can only hold tokens
            // back - the planner still clamps every figure to the real
            // balance, so a large number here spends nothing extra.
            'use_tokens' => 'nullable|array',
            'use_tokens.green' => 'nullable|integer|min:0|max:1000000',
            'use_tokens.yellow' => 'nullable|integer|min:0|max:1000000',
            'use_tokens.blue' => 'nullable|integer|min:0|max:1000000',

            // One per checkout ATTEMPT, minted by the page, reused on a retry
            // and replaced after a definite decline (Eric, 2026-12-19). A
            // repeat is answered with the original outcome rather than
            // charged again. 48 is the room the stored form leaves inside the
            // 64-character unique column once the line suffix is added.
            'idempotency_key' => 'nullable|string|max:48',
        ]);

        $user = Auth::user();
        $channel = (string) ($validated['channel'] ?? 'card');

        $result = $this->checkout->checkout(
            $validated['items'],
            // Bound from the session. A client-supplied member is never trusted.
            $this->entitlements->memberRef(),
            $user?->id,
            (string) ($validated['data_descriptor'] ?? ''),
            (string) ($validated['data_value'] ?? ''),
            $channel,
            // The wallet pays first on the token channel; the card, if one is
            // needed at all, covers only what is left.
            $channel === 'token',
            $this->tokenCaps($validated),
            isset($validated['idempotency_key']) ? (string) $validated['idempotency_key'] : null
        );

        return response()->json([
            'status' => $result['ok'],
            'code' => $result['code'],
            'message' => $result['message'],
            'data' => $result['data'],
        ], $this->statusFor($result));
    }

    /**
     * @param  array{ok: bool, code: string}  $result
     */
    private function statusFor(array $result): int
    {
        if ($result['ok']) {
            return 201;
        }

        return match ($result['code']) {
            // Our outage, so retrying is the right advice.
            'unavailable' => 503,
            // The bank said no. The request was fine.
            'payment_failed' => 402,
            default => 422,
        };
    }

    /**
     * What the member's wallet would cover for this cart.
     *
     * Read-only. Nothing is spent, no row is written, and the answer is
     * advisory until checkout runs — a balance can move between the two, and
     * checkout re-plans against the balance it finds then.
     */
    /**
     * The member's chosen mix, as the planner wants it.
     *
     * A colour the member did not pin stays uncapped rather than becoming
     * zero - leaving it out means "no preference", not "spend none of it".
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, int>
     */
    private function tokenCaps(array $validated): array
    {
        $caps = [];

        foreach (['green', 'yellow', 'blue'] as $colour) {
            $value = $validated['use_tokens'][$colour] ?? null;

            if ($value !== null) {
                $caps[$colour] = max(0, (int) $value);
            }
        }

        return $caps;
    }

    public function tokenQuote(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1|max:40',
            'items.*.pick_id' => 'nullable',
            'items.*.group_key' => 'nullable|string|max:64',
            'items.*.purchase_type' => 'required|string|in:PAW,PREPAID',
            // The member's chosen mix: how much of each colour they are
            // willing to spend. Absent means no limit, which is the default
            // green-then-yellow-then-blue order. A cap can only hold tokens
            // back - the planner still clamps every figure to the real
            // balance, so a large number here spends nothing extra.
            'use_tokens' => 'nullable|array',
            'use_tokens.green' => 'nullable|integer|min:0|max:1000000',
            'use_tokens.yellow' => 'nullable|integer|min:0|max:1000000',
            'use_tokens.blue' => 'nullable|integer|min:0|max:1000000',
        ]);

        $result = $this->checkout->quoteTokens(
            $validated['items'],
            Auth::id(),
            $this->tokenCaps($validated)
        );

        return response()->json([
            'status' => $result['ok'],
            'code' => $result['code'],
            'message' => $result['message'],
            'data' => $result['data'],
        ], $result['ok'] ? 200 : 422);
    }
}
