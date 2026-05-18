<?php

namespace App\Services\Wnba4Core;

use App\Models\WnbaRawGame;
use App\Services\WnbaTeamService;
use Carbon\Carbon;

class Wnba4CoreBoardService
{
    public function __construct(
        protected WnbaTeamService $teamService,
        protected Wnba4CoreOddsService $oddsService,
        protected Wnba4CoreGradingService $grading
    ) {
    }

    /**
     * @return array{
     *   franchises: array{eastern: array, western: array},
     *   rawGames: array,
     *   oddsByKey: array,
     *   ytd: array{wins: int, losses: int, season: string},
     *   seasons: array,
     *   conferenceLogos: array{eastern: string, western: string},
     *   statusImages: array,
     *   boardDate: string,
     *   headerDate: string
     * }
     */
    public function build(): array
    {
        $franchises = $this->teamService->franchisesForBoard();
        $byKey = collect($franchises)->keyBy('key');
        $conferences = config('wnba4core.conferences', []);
        $eastern = [];
        $western = [];

        foreach ($conferences['eastern'] ?? [] as $key) {
            if ($byKey->has($key)) {
                $eastern[] = $byKey->get($key);
            }
        }
        foreach ($conferences['western'] ?? [] as $key) {
            if ($byKey->has($key)) {
                $western[] = $byKey->get($key);
            }
        }

        $boardDate = Carbon::now('America/New_York')->toDateString();
        $ytdSeason = (string) Carbon::now('America/New_York')->year;
        $ytd = $this->grading->ytdFromRawGames($ytdSeason);

        $rawGames = WnbaRawGame::query()
            ->orderByDesc('game_date')
            ->get()
            ->map(fn (WnbaRawGame $g) => $g->toFrontendArray())
            ->values()
            ->all();

        $logoConfig = config('wnba4core.logos', []);
        $statusImages = [];
        foreach (config('wnba4core.status_images', []) as $status => $path) {
            $statusImages[$status] = asset($path);
        }

        return [
            'franchises' => [
                'eastern' => $eastern,
                'western' => $western,
            ],
            'rawGames' => $rawGames,
            'oddsByKey' => $this->oddsService->linesForDate($boardDate),
            'ytd' => [
                'wins' => $ytd['wins'],
                'losses' => $ytd['losses'],
                'season' => $ytdSeason,
            ],
            'seasons' => config('wnba4core.seasons', []),
            'conferenceLogos' => [
                'eastern' => asset($logoConfig['eastern'] ?? 'img/eastern_logo.png'),
                'western' => asset($logoConfig['western'] ?? 'img/western_logo.png'),
            ],
            'statusImages' => $statusImages,
            'boardDate' => $boardDate,
            'headerDate' => Carbon::now('America/New_York')->format('m/d'),
        ];
    }
}
