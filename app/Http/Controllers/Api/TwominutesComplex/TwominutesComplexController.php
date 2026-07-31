<?php

namespace App\Http\Controllers\Api\TwominutesComplex;

use App\Http\Controllers\Controller;
use App\Services\TwominutesComplex\TwominutesComplexPageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TwominutesComplexController extends Controller
{
    public function board(Request $request, TwominutesComplexPageService $service): JsonResponse
    {
        $sport = strtolower(trim((string) $request->query('sport', 'nba')));
        $data = $service->build($sport);

        return response()->json([
            'status' => true,
            'message' => '2 Mins Complex board loaded',
            'data' => $data,
        ]);
    }
}
