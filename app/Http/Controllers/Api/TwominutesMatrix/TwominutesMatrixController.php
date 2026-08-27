<?php

namespace App\Http\Controllers\Api\TwominutesMatrix;

use App\Http\Controllers\Controller;
use App\Services\TwominutesMatrix\TwominutesMatrixPageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TwominutesMatrixController extends Controller
{
    public function board(Request $request, TwominutesMatrixPageService $service): JsonResponse
    {
        $sport = strtolower(trim((string) $request->query('sport', config('twominutes_matrix.default_sport', 'cfb'))));
        $gameDate = $request->query('game_date');
        $boardType = $request->query('type', $request->query('side'));
        $data = $service->build(
            $sport,
            $gameDate ? (string) $gameDate : null,
            $boardType !== null ? (string) $boardType : null
        );

        return response()->json([
            'status' => true,
            'message' => '2 Mins Matrix board loaded',
            'data' => $data,
        ]);
    }

    public function file(Request $request, TwominutesMatrixPageService $service): JsonResponse
    {
        $filters = [
            'sport' => strtolower(trim((string) $request->query('sport', config('twominutes_matrix.default_sport', 'cfb')))),
            'game_date' => $request->query('game_date'),
            'tc' => $request->query('tc'),
            'team' => $request->query('team'),
            'q' => $request->query('q'),
            'scope' => $request->query('scope', 'day'),
        ];
        $page = max(1, (int) $request->query('page', 1));
        $perPage = $request->query('per_page') !== null ? (int) $request->query('per_page') : null;

        return response()->json([
            'status' => true,
            'message' => '2 Mins Matrix file board loaded',
            'data' => $service->fileBoard($filters, $page, $perPage),
        ]);
    }
}
