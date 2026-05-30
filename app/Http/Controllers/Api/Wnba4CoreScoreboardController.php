<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wnba4Core\UpdateWnba4CoreScoreboardRequest;
use App\Services\Wnba4Core\Wnba4CoreScoreboardService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Wnba4CoreScoreboardController extends Controller
{
    public function __construct(
        protected Wnba4CoreScoreboardService $service
    ) {
        $this->middleware('auth');
    }

    public function show(Request $request): JsonResponse
    {
        $season = (int) $request->query(
            'season',
            Carbon::now('America/New_York')->year
        );

        return response()->json([
            'status'  => true,
            'message' => 'YTD scoreboard loaded.',
            'data'    => $this->service->getForSeason($season),
        ]);
    }

    public function update(UpdateWnba4CoreScoreboardRequest $request): JsonResponse
    {
        $v = $request->validated();
        $data = $this->service->save(
            (int) $v['season'],
            (int) $v['wins'],
            (int) $v['losses']
        );

        return response()->json([
            'status'  => true,
            'message' => 'YTD wins and losses saved.',
            'data'    => $data,
        ]);
    }
}
