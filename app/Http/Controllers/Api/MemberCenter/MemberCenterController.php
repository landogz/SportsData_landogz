<?php

namespace App\Http\Controllers\Api\MemberCenter;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberCenter\BuyTokensRequest;
use App\Http\Requests\MemberCenter\RedeemPromoRequest;
use App\Http\Requests\MemberCenter\SubscribeRequest;
use App\Services\MemberCenter\MemberCenterService;
use App\Services\Tokens\TokenPurchaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class MemberCenterController extends Controller
{
    public function __construct(
        protected MemberCenterService $service,
        protected TokenPurchaseService $tokens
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

    /**
     * Open a PayPal order for a token pack. Credits nothing.
     */
    public function payPalCreateTokens(Request $request): JsonResponse
    {
        $request->validate(['pack' => ['required', 'string', 'max:64']]);

        try {
            $data = $this->tokens->beginPayPal(
                $request->user(),
                (string) $request->input('pack')
            );

            return response()->json(['status' => true, 'data' => $data]);
        } catch (InvalidArgumentException|RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        } catch (Throwable $e) {
            Log::error('PayPal token order failed', [
                'user_id' => optional($request->user())->id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Could not start the PayPal payment.',
                'errors' => [],
            ], 500);
        }
    }

    /**
     * Capture an approved PayPal order and credit the pack.
     */
    public function payPalCaptureTokens(Request $request): JsonResponse
    {
        $request->validate([
            'pack' => ['required', 'string', 'max:64'],
            'paypal_order_id' => ['required', 'string', 'max:64'],
        ]);

        try {
            $data = $this->tokens->completePayPal(
                $request->user(),
                (string) $request->input('pack'),
                (string) $request->input('paypal_order_id')
            );

            return response()->json([
                'status' => true,
                'message' => $data['message'],
                'data' => $data,
            ]);
        } catch (InvalidArgumentException|RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        } catch (Throwable $e) {
            // The money may well have moved, so this is logged loudly rather
            // than retried: crediting twice is worse than crediting late.
            Log::error('PayPal token capture failed', [
                'user_id' => optional($request->user())->id,
                'paypal_order_id' => $request->input('paypal_order_id'),
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'The payment could not be completed. Please contact support before trying again.',
                'errors' => [],
            ], 500);
        }
    }

    public function buyTokens(BuyTokensRequest $request): JsonResponse
    {
        try {
            // Through the gateway, always. The previous path credited the pack
            // outright and wrote the order as paid without charging anything,
            // which let any signed-in member mint spendable balance.
            $data = $this->tokens->purchase(
                $request->user(),
                (string) $request->input('pack'),
                (string) $request->input('data_descriptor'),
                (string) $request->input('data_value')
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
        } catch (RuntimeException $e) {
            // A declined card is the member's problem to fix, not a fault on
            // our side - tell them what the gateway said instead of burying it
            // in a 500 they can do nothing about.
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
