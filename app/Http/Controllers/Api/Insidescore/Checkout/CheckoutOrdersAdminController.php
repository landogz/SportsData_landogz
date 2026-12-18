<?php

namespace App\Http\Controllers\Api\Insidescore\Checkout;

use App\Http\Controllers\Controller;
use App\Repositories\Insidescore\Checkout\CheckoutOrderRepository;
use App\Services\Insidescore\Checkout\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class CheckoutOrdersAdminController extends Controller
{
    public function __construct(
        protected CheckoutOrderRepository $orders,
        protected CheckoutService $checkout
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $status = trim((string) $request->query('status', 'all'));
        $search = trim((string) $request->query('search', $request->query('q', '')));
        $perPage = min(100, max(10, (int) $request->query('per_page', 25)));

        $page = $this->orders->adminPaginate($status, $search, $perPage);

        $rows = collect($page->items())->map(function ($order) {
            return [
                'uuid' => $order->uuid,
                'status' => $order->status,
                'amount' => (float) $order->amount,
                'currency' => $order->currency,
                'membership_code' => $order->membership_code,
                'package_code' => $order->package_code,
                // Admin page: full inmate id (buyer receipts stay masked via orderPayload).
                'inmate_number' => (string) $order->inmate_number,
                'inmate_number_masked' => $this->checkout->maskInmate((string) $order->inmate_number),
                'inmate_name' => $order->inmate_name,
                'buyer_email' => optional($order->user)->email,
                'paypal_order_id' => $order->paypal_order_id,
                'created_at' => optional($order->created_at)->toDateTimeString(),
            ];
        })->values();

        return response()->json([
            'status' => true,
            'message' => 'Checkout orders loaded.',
            'data' => [
                'rows' => $rows,
                'total' => $page->total(),
                'per_page' => $page->perPage(),
                'current_page' => $page->currentPage(),
                'counts' => $this->orders->statusCounts(),
            ],
        ]);
    }

    public function link(Request $request, string $uuid): JsonResponse
    {
        $validated = $request->validate([
            'inmate_account_id' => 'required|integer|exists:inmate_accounts,id',
        ]);

        try {
            $data = $this->checkout->linkToInmate($uuid, (int) $validated['inmate_account_id']);

            return response()->json([
                'status' => true,
                'message' => 'Order linked and activated.',
                'data' => $data,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 404);
        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Unable to link order.',
                'errors' => [],
            ], 500);
        }
    }
}
