<?php

namespace App\Http\Controllers\Api\Insidescore;

use App\Http\Controllers\Controller;
use App\Services\Insidescore\CorrlinksAccountGroupService;
use Illuminate\Http\JsonResponse;

class CorrlinksAccountsController extends Controller
{
    public function __construct(
        private CorrlinksAccountGroupService $service
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Corrlinks accounts loaded.',
            'data' => $this->service->groupedAccounts(),
        ]);
    }
}
