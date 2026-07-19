<?php

namespace App\Repositories\Bobo;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WnbaOfficialBoxScoreRepository
{
    /**
     * Fetch official player box stats from a wnba.com box-score page.
     * Example: https://www.wnba.com/game/was-vs-gsv-1022600190/box-score
     *
     * @return list<array{name: string, pts: int, ast: int, reb: int, pra: int, team: string, game_id: string, source: string}>
     */
    public function fetchByGameUrl(string $url): array
    {
        $response = Http::timeout(30)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; SportsDataOdds/1.0)',
                'Accept' => 'text/html,application/xhtml+xml',
            ])
            ->get($url);

        if (! $response->successful()) {
            Log::warning('WNBA.com box score fetch failed', [
                'url' => $url,
                'status' => $response->status(),
            ]);

            return [];
        }

        return $this->parseNextDataBoxScore($response->body(), $url);
    }

    /**
     * @return list<array{name: string, pts: int, ast: int, reb: int, pra: int, team: string, game_id: string, source: string}>
     */
    public function fetchByGameId(string $gameId, string $slug = ''): array
    {
        $gameId = preg_replace('/\D+/', '', $gameId) ?: '';
        if ($gameId === '') {
            return [];
        }

        $candidates = [];
        if ($slug !== '') {
            $candidates[] = 'https://www.wnba.com/game/'.trim($slug, '/').'-'.$gameId.'/box-score';
        }
        $candidates[] = 'https://www.wnba.com/game/'.$gameId.'/box-score';

        foreach ($candidates as $url) {
            $rows = $this->fetchByGameUrl($url);
            if ($rows !== []) {
                return $rows;
            }
        }

        return [];
    }

    /**
     * @return list<array{name: string, pts: int, ast: int, reb: int, pra: int, team: string, game_id: string, source: string}>
     */
    private function parseNextDataBoxScore(string $html, string $sourceUrl): array
    {
        if (! preg_match('/<script id="__NEXT_DATA__" type="application\/json">(.*?)<\/script>/s', $html, $match)) {
            return [];
        }

        $json = json_decode($match[1], true);
        if (! is_array($json)) {
            return [];
        }

        $game = $json['props']['pageProps']['game'] ?? null;
        if (! is_array($game)) {
            return [];
        }

        $gameId = (string) ($game['gameId'] ?? '');
        $rows = [];

        foreach (['homeTeam', 'awayTeam'] as $side) {
            $team = is_array($game[$side] ?? null) ? $game[$side] : [];
            $tricode = (string) ($team['teamTricode'] ?? '');
            $players = is_array($team['players'] ?? null) ? $team['players'] : [];

            foreach ($players as $player) {
                if (! is_array($player)) {
                    continue;
                }

                $stats = is_array($player['statistics'] ?? null) ? $player['statistics'] : [];
                if ($stats === []) {
                    continue;
                }

                $name = trim((string) ($player['name'] ?? ''));
                if ($name === '') {
                    $name = trim(((string) ($player['firstName'] ?? '')).' '.((string) ($player['familyName'] ?? '')));
                }
                if ($name === '') {
                    continue;
                }

                $pts = (int) ($stats['points'] ?? 0);
                $ast = (int) ($stats['assists'] ?? 0);
                $reb = (int) ($stats['reboundsTotal'] ?? 0);

                $rows[] = [
                    'name' => $name,
                    'pts' => $pts,
                    'ast' => $ast,
                    'reb' => $reb,
                    'pra' => $pts + $ast + $reb,
                    'team' => $tricode,
                    'game_id' => $gameId,
                    'source' => 'wnba.com',
                    'source_url' => $sourceUrl,
                ];
            }
        }

        return $rows;
    }
}
