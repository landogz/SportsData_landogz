<?php

namespace App\Http\Controllers\Api\Insidescore\Checkout;

use App\Http\Controllers\Controller;
use App\Http\Requests\Insidescore\Checkout\CreateCheckoutOrderRequest;
use App\Services\Insidescore\Checkout\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        protected CheckoutService $checkout
    ) {
    }

    public function options(Request $request): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Checkout options loaded.',
            'data' => $this->checkout->options($request->user()),
        ]);
    }

    public function quote(Request $request): JsonResponse
    {
        try {
            $data = $this->checkout->quote(
                $request->query('membership_code', $request->query('membership')),
                $request->query('package_code', $request->query('package')),
                $request->user()
            );

            return response()->json([
                'status' => true,
                'message' => 'Quote ready.',
                'data' => $data,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        }
    }

    public function store(CreateCheckoutOrderRequest $request): JsonResponse
    {
        try {
            $data = $this->checkout->createOrder($request->user(), $request->validated());

            return response()->json([
                'status' => true,
                'message' => 'Order created.',
                'data' => $data,
            ], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Unable to create PayPal order.',
                'errors' => [],
            ], 502);
        }
    }

    public function capture(Request $request, string $uuid): JsonResponse
    {
        try {
            $data = $this->checkout->capture($request->user(), $uuid);

            return response()->json([
                'status' => true,
                'message' => 'Payment captured.',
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
            report($e);

            return response()->json([
                'status' => false,
                'message' => config('app.debug') ? $e->getMessage() : 'Unable to capture payment.',
                'errors' => [],
            ], 502);
        }
    }
}
