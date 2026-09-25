<?php

namespace App\Http\Controllers\HomepageV2;

use App\Http\Controllers\Controller;
use App\Services\RomperLobby\RomperBuzzContentService;
use App\Services\RomperLobby\RomperLobbyPageService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

/**
 * Standalone Peredion index-9 homepage at /homepage_v2.
 * Design source: public/peredion/index-9.html (SportsData branded).
 * What's Buzzing + Results Center: same stores as /romper-lobby.
 * Featured Marquee scoreboard: same spotlight alltimes counts as /home.
 */
class HomepageV2PageController extends Controller
{
    public function index(
        RomperBuzzContentService $buzzService,
        RomperLobbyPageService $lobbyPageService
    ): View {
        $lobby = $lobbyPageService->build();
        $spotlight = $this->spotlightScoreboard();

        return view('pages.homepage-v2.index', [
            'buzz' => $buzzService->get(),
            'results' => $lobby['results'] ?? [],
            'indicationTabs' => $lobby['indication_tabs'] ?? [],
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
