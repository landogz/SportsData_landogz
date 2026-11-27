<?php

namespace App\Http\Controllers\Api\Insidescore;

use App\Http\Controllers\Controller;
use App\Services\Insidescore\CorrlinksAccountGroupService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CorrlinksAccountsController extends Controller
{
    public function __construct(
        private CorrlinksAccountGroupService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        // Default = today ET. Service remaps 5:30–6:30 PM ET → tomorrow only.
        $dateInput = trim((string) $request->query('date', ''));
        $date = $dateInput !== ''
            ? Carbon::parse($dateInput, 'America/New_York')->toDateString()
            : Carbon::now('America/New_York')->toDateString();

        $data = $this->service->groupedAccounts($date);

        return response()->json([
            'status' => true,
            'message' => 'Corrlinks accounts loaded with Inmate Exchange TXT exports.',
            'data' => $data,
        ]);
    }
}
