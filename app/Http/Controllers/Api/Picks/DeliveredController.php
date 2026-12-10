<?php

namespace App\Http\Controllers\Api\Picks;

use App\Http\Controllers\Controller;
use App\Services\Picks\PicksEntitlementService;
use App\Services\Picks\StorefrontCatalogueService;
use Illuminate\Http\JsonResponse;

/**
 * "Your Picks", from the server.
 *
 * Delivery used to live in localStorage, which meant a buyer who paid on their
 * phone saw nothing on their laptop, lost everything when they cleared site
 * data, and could hand-write the key to "own" picks they never bought.
 *
 * The answer here is built from picks_orders for the signed-in member. No
 * identifier is read from the request, so a caller can only ever see what they
 * themselves have paid for.
 */
class DeliveredController extends Controller
{
    public function __construct(
        private PicksEntitlementService $entitlements,
        private StorefrontCatalogueService $catalogue
    ) {}

    public function index(): JsonResponse
    {
        // The live feed only fills gaps in older orders that predate delivery
        // snapshots. If it is unreachable the snapshots still answer, so a feed
        // outage must not take away what someone has already bought.
        try {
            $catalogue = $this->catalogue->catalogue();
        } catch (\Throwable) {
            $catalogue = [];
        }

        $items = $this->entitlements->delivered(null, $catalogue);

        return response()->json([
            'status' => true,
            'count' => count($items),
            'items' => $items,
        ]);
    }
}
