<?php

namespace App\Http\Controllers\Api\MemberCenter;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberCenter\BuyTokensRequest;
use App\Http\Requests\MemberCenter\RedeemPromoRequest;
use App\Http\Requests\MemberCenter\SubscribeRequest;
use App\Services\MemberCenter\MemberCenterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class MemberCenterController extends Controller
{
    public function __construct(
        protected MemberCenterService $service
    ) {
    }

    public function subscribe(SubscribeRequest $request): JsonResponse
    {
        try {
            $data = $this->service->subscribeWithTokens(
                $request->user(),
                (string) $request->input('plan'),
                $request->input('sport') ? (string) $request->input('sport') : null
            );

            return response()->json([
                'status' => true,
                'message' => $data['message'],
                'data' => $data,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to activate subscription.',
                'errors' => [],
            ], 500);
        }
    }

    public function createSubscriptionOrder(SubscribeRequest $request): JsonResponse
    {
        try {
            $data = $this->service->createSubscriptionOrder(
                $request->user(),
                (string) $request->input('plan'),
                $request->input('sport') ? (string) $request->input('sport') : null
            );

            return response()->json(['status' => true, 'message' => 'Order created.', 'data' => $data], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'errors' => []], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['status' => false, 'message' => 'Unable to start PayPal checkout.', 'errors' => []], 502);
        }
    }

    public function createTokenOrder(BuyTokensRequest $request): JsonResponse
    {
        try {
            $data = $this->service->createTokenOrder($request->user(), (string) $request->input('pack'));

            return response()->json(['status' => true, 'message' => 'Order created.', 'data' => $data], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'errors' => []], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['status' => false, 'message' => 'Unable to start PayPal checkout.', 'errors' => []], 502);
        }
    }

    public function captureOrder(Request $request, string $uuid): JsonResponse
    {
        try {
            $data = $this->service->captureOrder($request->user(), $uuid);

            return response()->json(['status' => true, 'message' => $data['message'], 'data' => $data]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'errors' => []], 404);
        } catch (RuntimeException $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'errors' => []], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['status' => false, 'message' => 'Unable to capture payment.', 'errors' => []], 502);
        }
    }

    public function redeemPromo(RedeemPromoRequest $request): JsonResponse
    {
        try {
            $data = $this->service->redeemPromo($request->user(), (string) $request->input('code'));

            return response()->json([
                'status' => true,
                'message' => $data['message'],
                'data' => $data,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to redeem promo.',
                'errors' => [],
            ], 500);
        }
    }

    public function entitlements(\Illuminate\Http\Request $request): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Entitlements loaded.',
            'data' => $this->service->entitlements($request->user()),
        ]);
    }
}
