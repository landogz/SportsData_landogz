<?php

namespace App\Http\Controllers\Api\Picks;

use App\Http\Controllers\Controller;
use App\Models\Picks\PicksOrder;
use App\Services\Picks\SalesLedgerService;
use App\Services\Picks\StorefrontCatalogueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

/**
 * Re-send one sale to the Experts app, from the ledger page.
 *
 * Safe to press twice: record_purchase upstream is idempotent by order_ref and
 * answers `duplicate: true` rather than writing a second sale.
 *
 * Not safe forever, though, and the page says so. Upstream refuses with 409
 * once the pick's lock time has passed — "this pick is locked and is no longer
 * on sale" — so an unreported sale can only be re-sent until the game starts.
 * After that the row needs fixing upstream by hand, and no button here will do
 * it.
 *
 * This moves no money. The gateway is finished with the order long before a
 * row can appear here as unreported; all that is being repaired is the ledger
 * that capper share is computed from.
 */
class PicksSalesController extends Controller
{
    public function __construct(
        private StorefrontCatalogueService $catalogue
    ) {}

    public function report(string $orderRef): JsonResponse
    {
        $order = PicksOrder::where('order_ref', $orderRef)->first();

        if ($order === null) {
            return response()->json(['status' => false, 'message' => 'Order not found.'], 404);
        }

        // Only an order that owes a report. A failed payment has no sale to
        // file, and filing one would invent revenue.
        if (! in_array($order->status, SalesLedgerService::BILLABLE, true)) {
            return response()->json([
                'status' => false,
                'message' => 'That order never took money, so there is no sale to report.',
            ], 422);
        }

        if (! config('picks.purchase_api_active')) {
            // Same trap as the settlement replay: with reporting off the call
            // answers success without sending anything, and marking it
            // reported would erase the only record that it is not.
            return response()->json([
                'status' => false,
                'message' => 'Upstream reporting is off (PICKS_PURCHASE_API_ACTIVE). Nothing was sent.',
            ], 409);
        }

        $result = $this->catalogue->recordPurchase([
            'order_ref' => $order->order_ref,
            'member_ref' => $order->member_ref,
            'pick_id' => $order->pick_id,
            'group_key' => $order->group_key,
            'purchase_type' => $order->purchase_type,
            'amount_cents' => $order->amount_cents,
            'capper_basis_cents' => $order->knownCapperBasisCents(),
            'currency' => $order->currency,
            'payment_ref' => (string) $order->gateway_transaction_id,
            'channel' => $order->channel,
            'play' => (string) $order->play,
            'rating_number' => (int) $order->rating_number,
            'rating_type' => (string) $order->rating_type,
            'bought_at' => (string) $order->bought_at,
        ]);

        $order->update([
            'meta' => array_merge((array) $order->meta, [
                'sale' => array_merge((array) data_get($order->meta, 'sale', []), [
                    'reported' => (bool) $result['status'],
                    'report_message' => (string) $result['message'],
                    'reported_at' => now('America/New_York')->toDateTimeString(),
                    'retried' => true,
                    // Only reachable with reporting on, so a success here
                    // really did leave the building.
                    'mode' => 'upstream',
                ]),
            ]),
        ]);

        if (! $result['status']) {
            Log::error('picks.sale_retry_failed', [
                'order_ref' => $order->order_ref,
                'message' => (string) $result['message'],
            ]);
        }

        return response()->json([
            'status' => (bool) $result['status'],
            'message' => (string) $result['message'],
            'reported' => (bool) $result['status'],
        ], $result['status'] ? 200 : 502);
    }
}
