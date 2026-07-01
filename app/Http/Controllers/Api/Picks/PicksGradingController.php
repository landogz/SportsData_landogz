<?php

namespace App\Http\Controllers\Api\Picks;

use App\Http\Controllers\Controller;
use App\Services\Picks\PicksGradingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PicksGradingController extends Controller
{
    public function datatable(Request $request, PicksGradingService $service): JsonResponse
    {
        $payload = $service->datatable($request);
        $status = $payload['status'] ? 200 : 422;

        return response()->json($payload, $status);
    }
}
