<?php

namespace App\Http\Controllers\Api\FourCore;

use App\Http\Controllers\Controller;
use App\Http\Requests\FourCore\RolloverRequest;
use App\Services\FourCore\FourCoreService;
use Illuminate\Http\JsonResponse;

class FourCoreRolloverController extends Controller
{
    public function __construct(
        private FourCoreService $fourCore
    ) {}

    /**
     * What a rollover would do, so the confirmation can name real numbers.
     */
    public function show(): JsonResponse
    {
        $from = $this->fourCore->activeSeason();
        $to = max($from + 1, $this->fourCore->currentSeason());
        $combined = $this->fourCore->combined($from);

        return response()->json([
            'status' => true,
            'message' => 'Four Core season loaded',
            'data' => [
                'from' => $from,
                'to' => $to,
                'seasons' => $this->fourCore->seasons(),
                'record' => $combined['record'],
                'profit' => $combined['profit_display'],
                // The leagues that will be opened, not just the ones that were
                // scored, so the confirmation matches what the rollover writes.
                'leagues' => array_map(
                    fn (string $league) => $this->fourCore->leagueLabel($league),
                    $this->fourCore->leaguesToOpen($from)
                ),
            ],
        ]);
    }

    public function store(RolloverRequest $request): JsonResponse
    {
        try {
            $result = $this->fourCore->rollover(
                $request->fromSeason(),
                $request->toSeason()
            );
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => ['to' => [$e->getMessage()]],
            ], 422);
        }

        return response()->json([
            'status' => true,
            'message' => sprintf(
                '%d moved to last year. %d is open at 0-0 across %d leagues.',
                $result['from'],
                $result['to'],
                count($result['leagues'])
            ),
            'data' => $result,
        ]);
    }
}
