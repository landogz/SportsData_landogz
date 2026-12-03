<?php

namespace App\Http\Controllers\Api\Picks;

use App\Http\Controllers\Controller;
use App\Services\Picks\PriceAuthority;
use App\Services\Picks\StorefrontCatalogueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StorefrontPurchaseController extends Controller
{
    /** What a buyer is told when a line cannot be priced. */
    private const REJECTION_MESSAGES = [
        PriceAuthority::REASON_EXPIRED => 'This play has locked and is no longer for sale.',
        PriceAuthority::REASON_NOT_FOUND => 'This play is no longer on the board.',
        PriceAuthority::REASON_NO_PRICE => 'This play has no price set. Please contact support.',
        // Our fault, not the buyer's: the picks feed is unreachable, so we
        // cannot tell what anything costs. Deliberately vague to the customer.
        PriceAuthority::REASON_NOT_LIVE => 'Checkout is briefly unavailable. Please try again in a moment.',
    ];

    public function __construct(
        private StorefrontCatalogueService $catalogue,
        private PriceAuthority $prices
    ) {}

    /**
     * May a purchase still be recorded without any payment?
     *
     * Blank setting means decide from the gateway: once cards are live, this
     * route is a way to be handed picks for free, so it closes itself rather
     * than waiting for someone to remember.
     */
    private function unpaidRecordingAllowed(): bool
    {
        $setting = config('picks.allow_unpaid_record');

        // Null means unset. Do not test with (string) — env() gives boolean
        // false for "false", which casts to '' and would read as unset.
        if ($setting !== null && $setting !== '') {
            return filter_var($setting, FILTER_VALIDATE_BOOLEAN);
        }

        return ! (bool) config('authorizenet.enabled');
    }

    public function record(Request $request): JsonResponse
    {
        if (! $this->unpaidRecordingAllowed()) {
            Log::warning('picks.unpaid_record_blocked', [
                'member' => Auth::id(),
                'ip' => $request->ip(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Please complete checkout to unlock these plays.',
            ], 410);
        }

        $itemRules = [
            'pick_id' => 'nullable',
            'group_key' => 'nullable|string|max:64',
            'purchase_type' => 'required|string|in:PAW,PREPAID',
            // Advisory only. PriceAuthority overwrites this with the server's
            // own figure; it is accepted so a mismatch can be logged.
            'amount_cents' => 'nullable|integer|min:0',
            'currency' => 'nullable|string|max:8',
            'payment_ref' => 'nullable|string|max:128',
            'channel' => 'nullable|string|in:card,token,paw',
            // Grade-challenge wedge (Marc): buy time · last hour · closing line
            'play' => 'nullable|string|max:255',
            'rating_number' => 'nullable|integer|min:0|max:5',
            'rating_type' => 'nullable|string|max:32',
            'bought_at' => 'nullable|string|max:64',
            'last_hour' => 'nullable|string|max:128',
            'closing_line' => 'nullable|string|max:128',
        ];

        // Prefer one cart payload (avoids throttle:10,1 mid-checkout). Single-item body still works.
        if ($request->has('items')) {
            $validated = $request->validate([
                'items' => 'required|array|min:1|max:40',
                'items.*.pick_id' => $itemRules['pick_id'],
                'items.*.group_key' => $itemRules['group_key'],
                'items.*.purchase_type' => $itemRules['purchase_type'],
                'items.*.amount_cents' => $itemRules['amount_cents'],
                'items.*.currency' => $itemRules['currency'],
                'items.*.payment_ref' => $itemRules['payment_ref'],
                'items.*.channel' => $itemRules['channel'],
                'items.*.play' => $itemRules['play'],
                'items.*.rating_number' => $itemRules['rating_number'],
                'items.*.rating_type' => $itemRules['rating_type'],
                'items.*.bought_at' => $itemRules['bought_at'],
                'items.*.last_hour' => $itemRules['last_hour'],
                'items.*.closing_line' => $itemRules['closing_line'],
            ]);
            $rows = $validated['items'];
        } else {
            $validated = $request->validate($itemRules);
            $rows = [$validated];
        }

        $user = Auth::user();
        // Always bind member from session — never trust client member_ref.
        $memberRef = $user
            ? (string) ($user->id ?? $user->email ?? 'member')
            : 'guest';

        // Same rule as member_ref above, applied to money: the price comes from
        // the server's own catalogue, never from the request body. The browser's
        // figure is kept only long enough to log a mismatch.
        $priced = [];
        $rejected = [];

        foreach ($rows as $index => $row) {
            $quote = $this->prices->resolve(
                isset($row['pick_id']) && $row['pick_id'] !== null ? (string) $row['pick_id'] : null,
                isset($row['group_key']) ? (string) $row['group_key'] : null,
                (string) ($row['purchase_type'] ?? 'PREPAID')
            );

            if (! $quote['ok']) {
                $rejected[] = [
                    'index' => $index,
                    'pick_id' => $row['pick_id'] ?? null,
                    'group_key' => $row['group_key'] ?? null,
                    'reason' => $quote['reason'],
                    'message' => self::REJECTION_MESSAGES[$quote['reason']] ?? 'This play cannot be bought right now.',
                ];

                continue;
            }

            $this->prices->reconcile(
                $quote['amount_cents'],
                isset($row['amount_cents']) ? (int) $row['amount_cents'] : null,
                [
                    'member_ref' => $memberRef,
                    'pick_id' => $row['pick_id'] ?? null,
                    'group_key' => $row['group_key'] ?? null,
                    'purchase_type' => $row['purchase_type'] ?? null,
                ]
            );

            $row['amount_cents'] = $quote['amount_cents'];
            $priced[] = $row;
        }

        // One bad line fails the cart. Recording part of an order the buyer
        // thought was whole is worse than making them remove the dead play.
        if ($rejected !== []) {
            // A dead picks feed is an outage on our side, so it answers 503 and
            // invites a retry. A locked or missing play is a cart problem, 422,
            // and retrying will not help until the buyer changes the cart.
            $outage = false;
            foreach ($rejected as $row) {
                if ($row['reason'] === PriceAuthority::REASON_NOT_LIVE) {
                    $outage = true;

                    break;
                }
            }

            return response()->json([
                'status' => false,
                'message' => $outage
                    ? self::REJECTION_MESSAGES[PriceAuthority::REASON_NOT_LIVE]
                    : (count($rejected) === 1
                        ? $rejected[0]['message']
                        : count($rejected).' plays in your cart are no longer available.'),
                'data' => ['rejected' => $rejected],
            ], $outage ? 503 : 422);
        }

        $result = $this->catalogue->recordPurchases($priced, $memberRef);

        return response()->json([
            'status' => $result['status'],
            'message' => $result['message'],
            'data' => $result['data'],
        ], $result['status'] ? 201 : 422);
    }

    public function help(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:120',
            'pick_id' => 'nullable',
            'note' => 'nullable|string|max:500',
            'play' => 'nullable|string|max:255',
            'rating_number' => 'nullable|integer|min:0|max:5',
            'rating_type' => 'nullable|string|max:32',
            'bought_at' => 'nullable|string|max:64',
            'last_hour' => 'nullable|string|max:128',
            'closing_line' => 'nullable|string|max:128',
        ]);

        $user = Auth::user();
        if ($user) {
            $validated['member_ref'] = (string) ($user->id ?? $user->email ?? '');
            if (empty($validated['name'])) {
                $validated['name'] = (string) ($user->name ?? $user->email ?? 'Member');
            }
        }

        $result = $this->catalogue->askForHelp($validated);

        return response()->json([
            'status' => true,
            'message' => $result['message'],
            'data' => $result['data'],
        ]);
    }
}
