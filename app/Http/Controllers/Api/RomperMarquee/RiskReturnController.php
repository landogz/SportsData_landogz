<?php

namespace App\Http\Controllers\Api\RomperMarquee;

use App\Http\Controllers\Controller;
use App\Services\RomperMarquee\RomperMarqueeRiskReturnService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RiskReturnController extends Controller
{
    public function show(Request $request, RomperMarqueeRiskReturnService $service): JsonResponse
    {
        $validated = $request->validate([
            'year' => 'nullable|integer|min:2000|max:2100',
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        $filters = [
            'year' => isset($validated['year']) ? (int) $validated['year'] : null,
            'month' => isset($validated['month']) ? (int) $validated['month'] : null,
        ];

        return response()->json([
            'status' => true,
            'message' => 'Marquee risk & return loaded',
            'data' => $service->build($filters),
        ]);
    }
}
