<?php

namespace App\Http\Controllers\HomepageV2;

use App\Http\Controllers\Controller;
use App\Services\HomepageV2\HomepageV2ScoreboardBarService;
use App\Services\RomperLobby\RomperLobbyPageService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

/**
 * Standalone Peredion index-9 homepage at /homepage_v2.
 * LIVE bar + romper-lobby mirror (feeds / marquee / buzz) share lobby build().
 */
class HomepageV2PageController extends Controller
{
    public function index(
        RomperLobbyPageService $lobbyPageService,
        HomepageV2ScoreboardBarService $scoreboardBar
    ): View {
        $lobby = $lobbyPageService->build();
        $spotlight = $this->spotlightScoreboard();
        $featured = $scoreboardBar->featured('2026');

        return view('pages.homepage-v2.index', [
            'lobby' => $lobby,
            'buzz' => $lobby['buzz'] ?? [],
            'results' => $lobby['results'] ?? [],
            'indicationTabs' => $lobby['indication_tabs'] ?? [],
            'scoreboardCfb' => $featured['cfb'] ?? [],
            'scoreboardNfl' => $featured['nfl'] ?? [],
            'winCount' => $spotlight['winCount'],
            'lossCount' => $spotlight['lossCount'],
            'formattedRecordDate' => $spotlight['formattedRecordDate'],
            'dateString' => $spotlight['dateString'],
        ]);
    }

    /**
     * Same spotlight alltimes row /home uses for the Y'Day Wins/Loss board.
     *
     * @return array{winCount:int,lossCount:int,formattedRecordDate:string,dateString:string}
     */
    private function spotlightScoreboard(): array
    {
        $row = DB::table('alltimes')
            ->where('sport', 'spotlight')
            ->orderByDesc('date')
            ->limit(1)
            ->first();

        $winCount = (int) ($row->win ?? 0);
        $lossCount = (int) ($row->loss ?? 0);
        $formattedRecordDate = '';
        $dateString = "Y'Day";

        if (! empty($row->date)) {
            $recordDate = Carbon::parse($row->date);
            $formattedRecordDate = $recordDate->format('m/d');
            $dateString = $recordDate->isToday() ? 'Today' : "Y'Day";
        }

        return compact('winCount', 'lossCount', 'formattedRecordDate', 'dateString');
    }
}
