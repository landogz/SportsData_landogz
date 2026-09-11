<?php

namespace App\Http\Controllers\Api\CfbPlayoffs2026;

use App\Http\Controllers\Controller;
use App\Http\Requests\CfbPlayoffs2026\SaveCfbTop24Request;
use App\Http\Requests\CfbPlayoffs2026\SetCfbTop24ActiveYearRequest;
use App\Services\CfbPlayoffs2026\CfbTop24Service;
use App\Services\Twominutes4d\Twominutes4dTop24Sync;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class CfbTop24Controller extends Controller
{
    public function __construct(
        protected CfbTop24Service $service
    ) {
        $this->middleware('auth');
    }

    public function show(Request $request): JsonResponse
    {
        $queryYear = $request->query('year');
        $year = ($queryYear === null || $queryYear === '') ? null : (int) $queryYear;
        if ($year !== null && !CfbTop24Service::isAllowedYear($year)) {
            return response()->json([
                'status' => false,
                'message' => 'That season year is not available.',
                'errors' => [
                    'year' => ['Pick a year from ' . CfbTop24Service::minYear() . ' to ' . CfbTop24Service::maxYear() . '.'],
                ],
            ], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'CFB Top 24 roster loaded.',
            'data' => $this->service->bundle($year),
        ]);
    }

    public function update(SaveCfbTop24Request $request, Twominutes4dTop24Sync $top24Sync): JsonResponse
    {
        $year = (int) ($request->validated()['year'] ?? CfbTop24Service::YEAR);
        $slots = $request->validated()['slots'];
        $data = $this->service->save($slots, $year);

        try {
            // Anchor 4D is_top24 to this static roster (clear teams removed from Top 24).
            $top24Sync->syncCfb($year, true);
        } catch (Throwable $e) {
            Log::warning('cfb_top24.sync_4d_failed', [
                'year' => $year,
                'message' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Top 24 roster saved.',
            'data' => $data,
        ]);
    }

    public function setActiveYear(SetCfbTop24ActiveYearRequest $request): JsonResponse
    {
        $year = (int) $request->validated()['year'];

        return response()->json([
            'status' => true,
            'message' => $year . ' is now the default Top 24 year.',
            'data' => $this->service->setActiveYear($year),
        ]);
    }
}
