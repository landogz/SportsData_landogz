<?php

namespace App\Http\Controllers\Api\MemberCenter;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberCenter\BuyTokensRequest;
use App\Http\Requests\MemberCenter\RedeemPromoRequest;
use App\Http\Requests\MemberCenter\SubscribeRequest;
use App\Services\MemberCenter\MemberCenterService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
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
            $data = $this->service->subscribe(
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

    public function buyTokens(BuyTokensRequest $request): JsonResponse
    {
        try {
            $data = $this->service->buyTokens($request->user(), (string) $request->input('pack'));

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
                'message' => 'Unable to purchase tokens.',
                'errors' => [],
            ], 500);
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
