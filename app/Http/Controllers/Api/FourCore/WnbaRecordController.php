<?php

namespace App\Http\Controllers\Api\FourCore;

use App\Http\Controllers\Controller;
use App\Services\Wnba4Core\Wnba4CoreScoreboardService;
use Illuminate\Http\JsonResponse;

/**
 * Hands the WNBA 4 Core season record to the Four Core admin page, so the
 * record kept on /wnba4 does not have to be copied out by hand.
 */
class WnbaRecordController extends Controller
{
    public function __construct(
        private Wnba4CoreScoreboardService $scoreboard
    ) {}

    public function show(): JsonResponse
    {
        $record = $this->scoreboard->latest();

        if ($record === null) {
            return response()->json([
                'status' => false,
                'message' => 'No WNBA record on file yet. Set the season total on the WNBA 4 Core page first.',
                'errors' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => sprintf('WNBA %d is %s.', $record['season'], $record['record']),
            'data' => $record,
        ]);
    }
}
