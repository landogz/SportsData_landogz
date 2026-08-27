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
        $sport = strtolower(trim((string) $request->query('sport', config('twominutes_complex.default_sport', 'cfb'))));
        $gameDate = $request->query('game_date');
        $boardType = $request->query('type', $request->query('side'));
        $data = $service->build(
            $sport,
            $gameDate ? (string) $gameDate : null,
            $boardType !== null ? (string) $boardType : null
        );

        return response()->json([
            'status' => true,
            'message' => '2 Mins Complex board loaded',
            'data' => $data,
        ]);
    }

    public function file(Request $request, TwominutesComplexPageService $service): JsonResponse
    {
        $filters = [
            'sport' => strtolower(trim((string) $request->query('sport', config('twominutes_complex.default_sport', 'cfb')))),
            'game_date' => $request->query('game_date'),
            'tc' => $request->query('tc'),
            'team' => $request->query('team'),
            'q' => $request->query('q'),
            'type' => $request->query('type', $request->query('side')),
        ];
        $page = max(1, (int) $request->query('page', 1));
        $perPage = $request->query('per_page') !== null ? (int) $request->query('per_page') : null;

        return response()->json([
            'status' => true,
            'message' => '2 Mins Complex file board loaded',
            'data' => $service->fileBoard($filters, $page, $perPage),
        ]);
    }
}
