<?php

namespace App\Http\Controllers\Api\TwominutesComplex;

use App\Http\Controllers\Controller;
use App\Services\TwominutesComplex\TwominutesComplexService;
use Illuminate\Http\JsonResponse;
use Throwable;

class TwominutesComplexController extends Controller
{
    public function show(TwominutesComplexService $service): JsonResponse
    {
        try {
            return response()->json([
                'status' => true,
                'message' => '2 Mins Complex loaded',
                'data' => $service->build(),
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to load 2 Mins Complex data.',
                'errors' => [],
            ], 500);
        }
    }
}
