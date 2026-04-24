<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\MlbGame;
use Carbon\Carbon;

class MlbScheduleScraper
{
    const BASE_URL = 'https://statsapi.mlb.com/api/v1';
    const SEASON   = 2026;

    /**
     * MLB Stats API abbreviations → sportsdata.com `teams.team_abbreviation`.
     */
    const ABBR_MAP = [
        'CHC' => 'CUB',
        'CHW' => 'CWS',
        'KC'  => 'KAN',
        'SD'  => 'SDG',
        'SF'  => 'SFO',
        'TB'  => 'TAM',
        'WSH' => 'WAS',
        'AZ'  => 'ARI',
        'ATH' => 'OAK',
    ];

    private function normalizeAbbr(?string $abbr): ?string
    {
        if (!$abbr) return null;
        $abbr = strtoupper(trim($abbr));
        return self::ABBR_MAP[$abbr] ?? $abbr;
    }

    /**
     * Scrape full 2026 MLB schedule and upsert into mlb_games.
     */
    public function scrapeFullSchedule(): array
    {
        $response = Http::timeout(30)->get(self::BASE_URL . '/schedule', [
            'sportId'  => 1,
            'season'   => self::SEASON,
            'gameType' => 'R',
            'hydrate'  => 'team,linescore',
        ]);

        if (!$response->successful()) {
            throw new \Exception('MLB API request failed: ' . $response->status());
        }

        $data           = $response->json();
        $gamesProcessed = 0;
        $seriesTracker  = [];

        foreach ($data['dates'] ?? [] as $dateBlock) {
            $gameDate = $dateBlock['date'];

            foreach ($dateBlock['games'] ?? [] as $game) {
                $homeTeamId = $this->normalizeAbbr(
                    $game['teams']['home']['team']['abbreviation']
                    ?? ($game['teams']['home']['team']['teamCode'] ?? null)
                );
                $awayTeamId = $this->normalizeAbbr(
                    $game['teams']['away']['team']['abbreviation']
                    ?? ($game['teams']['away']['team']['teamCode'] ?? null)
                );

                if (!$homeTeamId || !$awayTeamId) {
                    continue;
                }

                $seriesKey = $this->buildSeriesKey($homeTeamId, $awayTeamId, $gameDate);
                $seriesTracker[$seriesKey] = ($seriesTracker[$seriesKey] ?? 0) + 1;
                $gameNumber = $seriesTracker[$seriesKey];

                $isFinal = ($game['status']['detailedState'] ?? '') === 'Final';
                $scoreHome = $isFinal ? ($game['teams']['home']['score'] ?? null) : null;
                $scoreAway = $isFinal ? ($game['teams']['away']['score'] ?? null) : null;
                $resultHome = $isFinal && $scoreHome !== null && $scoreAway !== null
                    ? ($scoreHome > $scoreAway ? 'W' : 'L') : null;
                $resultAway = $isFinal && $scoreHome !== null && $scoreAway !== null
                    ? ($scoreAway > $scoreHome ? 'W' : 'L') : null;

                MlbGame::updateOrCreate(
                    ['event_id' => (string) $game['gamePk']],
                    [
                        'game_date'             => $gameDate,
                        'game_time'             => isset($game['gameDate'])
                            ? Carbon::parse($game['gameDate'])->format('H:i:s') : null,
                        'home_team_id'          => $homeTeamId,
                        'away_team_id'          => $awayTeamId,
                        'game_number_in_series' => $gameNumber,
                        'series_id'             => $seriesKey,
                        'score_home'            => $scoreHome,
                        'score_away'            => $scoreAway,
                        'result_home'           => $resultHome,
                        'result_away'           => $resultAway,
                        'is_final'              => $isFinal,
                        'day_of_week'           => Carbon::parse($gameDate)->dayOfWeekIso,
                    ]
                );

                $gamesProcessed++;
            }
        }

        return ['games_processed' => $gamesProcessed];
    }

    /**
     * Pull yesterday's final scores and mark them complete.
     */
    public function updateYesterdayResults(): void
    {
        $yesterday = Carbon::yesterday()->format('Y-m-d');

        $response = Http::timeout(20)->get(self::BASE_URL . '/schedule', [
            'sportId' => 1,
            'date'    => $yesterday,
            'hydrate' => 'linescore',
        ]);

        if (!$response->successful()) {
            Log::warning('[MlbScheduleScraper] yesterday results fetch failed', [
                'status' => $response->status(),
            ]);
            return;
        }

        $games = $response->json()['dates'][0]['games'] ?? [];

        foreach ($games as $game) {
            if (($game['status']['detailedState'] ?? '') !== 'Final') {
                continue;
            }

            $scoreHome = $game['teams']['home']['score'] ?? null;
            $scoreAway = $game['teams']['away']['score'] ?? null;
            if ($scoreHome === null || $scoreAway === null) {
                continue;
            }

            MlbGame::where('event_id', (string) $game['gamePk'])->update([
                'score_home'  => $scoreHome,
                'score_away'  => $scoreAway,
                'result_home' => $scoreHome > $scoreAway ? 'W' : 'L',
                'result_away' => $scoreAway > $scoreHome ? 'W' : 'L',
                'is_final'    => true,
            ]);
        }

        app(MlbStatsCalculator::class)->recalculateAll();
    }

    private function buildSeriesKey(string $home, string $away, string $date): string
    {
        $weekStart = Carbon::parse($date)->startOfWeek()->format('Ymd');
        return strtoupper($home) . '-' . strtoupper($away) . '-' . $weekStart;
    }
}
