<?php

namespace App\Http\Controllers\Api\MemberEmailSettings;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberEmailSettings\UpdateMemberEmailSettingsRequest;
use App\Services\MemberEmailSettings\MemberEmailSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class MemberEmailSettingsController extends Controller
{
    public function __construct(
        private MemberEmailSettingsService $service
    ) {}

    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Email settings loaded',
            'data' => $this->service->status($request->user()),
        ]);
    }

    public function update(UpdateMemberEmailSettingsRequest $request): JsonResponse
    {
        try {
            $receive = $request->boolean('receive_marquee_email');
            $data = $this->service->set($request->user(), $receive, $request->ip());
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to save email settings.',
                'errors' => [],
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => $data['receive_marquee_email']
                ? 'You will receive SportsData / Marquee emails.'
                : 'You were removed from the Recipients list.',
            'data' => $data,
        ]);
    }
}
