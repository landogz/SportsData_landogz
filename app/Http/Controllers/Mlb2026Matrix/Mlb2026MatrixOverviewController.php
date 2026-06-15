<?php

namespace App\Http\Controllers\Mlb2026Matrix;

use App\Http\Controllers\Controller;
use App\Services\Mlb2minsTest\Mlb2minsTestDataService;
use Illuminate\Http\Request;

class Mlb2026MatrixOverviewController extends Controller
{
    public function index(Request $request, Mlb2minsTestDataService $dataService)
    {
        $data = $dataService->build($request);
        $ytd = $data['gradingMetrics']['today']['ytd'] ?? [];
        $scoreboard = $data['scoreboard'] ?? null;
        $sbWin = $scoreboard ? (int) ($scoreboard->season_w ?? 0) : 0;
        $sbLoss = $scoreboard ? (int) ($scoreboard->season_l ?? 0) : 0;
        $pnlDollars = $data['gradingMetrics']['today']['pnl']['dollars']
            ?? $data['pnl']['daily']['dollars']
            ?? 0;

        return view('pages.mlb2026-matrix.overview', [
            'matrixLiveUrl' => route('mlb2mins-test.index'),
            'matrixSnapshotUrl' => url('/api/mlb/matrix-snapshot'),
            'matrixYtdWin' => (int) ($ytd['w'] ?? $sbWin),
            'matrixYtdLoss' => (int) ($ytd['l'] ?? $sbLoss),
            'matrixPnlDollars' => (int) abs($pnlDollars),
            'matrixIsViewingToday' => (bool) ($data['isViewingToday'] ?? true),
        ]);
    }
}
