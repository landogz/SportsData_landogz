<?php

namespace App\Http\Controllers\Api\CfbPlayoffs2026;

use App\Http\Controllers\Controller;
use App\Services\CfbPlayoffs2026\CfbConferenceService;
use Illuminate\Http\JsonResponse;

class CfbConferenceController extends Controller
{
    public function index(CfbConferenceService $service): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'CFB 2026 conferences loaded.',
            'data' => $service->catalog(),
        ]);
    }
}
