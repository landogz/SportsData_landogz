<?php

namespace App\Http\Controllers\Api\Insidescore;

use App\Http\Controllers\Controller;
use App\Services\Insidescore\InmateExchangeAllService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InmateExchangeAllController extends Controller
{
    public function __construct(
        private InmateExchangeAllService $service
    ) {}

    /**
     * Generate Inmate Exchange All history file — finals only (FScore/ATS).
     * Query: ?date=YYYY-MM-DD (defaults to today ET).
     * Same windows as corrlinks-accounts: 1–6 AM ET yesterday+today; 5:30–6:30 PM ET → tomorrow.
     */
    public function store(Request $request): JsonResponse
    {
        $dateInput = trim((string) $request->input('date', $request->query('date', '')));
        $date = $dateInput !== ''
            ? Carbon::parse($dateInput, 'America/New_York')->toDateString()
            : null;

        $data = $this->service->generate($date);

        return response()->json([
            'status' => true,
            'message' => $data['empty']
                ? 'Inmate Exchange All generated (empty — no finals).'
                : 'Inmate Exchange All generated (finals only).',
            'data' => [
                'date' => $data['date'],
                'file' => $data['file'],
                'url' => $data['url'],
                // Full history list after this generate (same shape as /all/history).
                'generations' => $this->service->history(),
            ],
        ]);
    }

    /**
     * List past All generation files (date + file only).
     */
    public function history(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Inmate Exchange All generation history.',
            'data' => [
                'generations' => $this->service->history(),
            ],
        ]);
    }
}
