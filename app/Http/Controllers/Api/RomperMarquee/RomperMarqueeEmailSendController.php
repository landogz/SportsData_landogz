<?php

namespace App\Http\Controllers\Api\RomperMarquee;

use App\Http\Controllers\Controller;
use App\Http\Requests\RomperMarquee\SendRomperMarqueeEmailRequest;
use App\Services\RomperMarquee\RomperMarqueeEmailSendService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use Throwable;

class RomperMarqueeEmailSendController extends Controller
{
    public function __construct(
        private RomperMarqueeEmailSendService $service
    ) {}

    public function recipients(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Recipients loaded',
            'data' => [
                'contacts' => $this->service->contactPayload(),
            ],
        ]);
    }

    public function send(SendRomperMarqueeEmailRequest $request): JsonResponse
    {
        try {
            $count = $this->service->send(
                $request->input('to_ids', []),
                (string) $request->input('subject')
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
                'message' => 'Unable to send the Marquee email.',
                'errors' => [],
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'Sent to '.$count.' recipient'.($count === 1 ? '' : 's').'.',
            'data' => ['sent' => $count],
        ]);
    }
}
