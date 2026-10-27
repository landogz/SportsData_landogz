<?php

namespace App\Http\Controllers\Api\EmailListUnsubscribe;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmailListUnsubscribe\UnsubscribeRequest;
use App\Services\EmailListUnsubscribe\EmailListUnsubscribeService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use Throwable;

class EmailListUnsubscribeController extends Controller
{
    public function __construct(
        private EmailListUnsubscribeService $service
    ) {}

    public function store(UnsubscribeRequest $request): JsonResponse
    {
        try {
            $data = $this->service->unsubscribe(
                (string) $request->input('email'),
                $request->input('expires'),
                (string) $request->input('token')
            );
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
                'message' => 'Unable to unsubscribe right now.',
                'errors' => [],
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => $data['already']
                ? 'You are already unsubscribed.'
                : 'You have been removed from the Recipients list.',
            'data' => $data,
        ]);
    }
}
