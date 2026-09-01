<?php

namespace App\Http\Controllers\Api\TwoMinsAdmin;

use App\Http\Controllers\Concerns\RespondsWithEnvelope;
use App\Http\Controllers\Controller;
use App\Services\TwoMinsAdmin\TwoMinsAnalyzeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The Analyze read. Read-only: it reports on the edit history, it never changes
 * a board.
 */
class TwoMinsAnalyzeController extends Controller
{
    use RespondsWithEnvelope;

    public function __construct(
        protected TwoMinsAnalyzeService $service
    ) {
        $this->middleware('auth');
    }

    public function show(Request $request): JsonResponse
    {
        $sport = (string) $request->get('sport', 'nfl');
        $weeks = $request->filled('weeks') ? (int) $request->get('weeks') : null;
        $board = $request->filled('board') ? (string) $request->get('board') : null;

        return $this->envelope(
            fn () => $this->service->analyze($sport, $weeks, $board),
            'Analysis ready.'
        );
    }
}
