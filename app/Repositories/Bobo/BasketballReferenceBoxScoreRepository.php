<?php

namespace App\Repositories\Bobo;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BasketballReferenceBoxScoreRepository
{
    /**
     * Fetch player PTS/AST/REB for a sport/date from Basketball-Reference day box scores.
     * Used to discover games and as a backup when BettingPros / WNBA.com are unavailable.
     *
     * @return array{games_links: list<string>, players: list<array{name: string, pts: int, ast: int, reb: int, pra: int, source: string}>}
     */
    public function fetchDayPlayers(string $sport, string $date): array
    {
        $sport = strtoupper($sport);
        $day = Carbon::parse($date, 'America/New_York');

        $indexUrl = $sport === 'WNBA'
            ? sprintf(
                'https://www.basketball-reference.com/wnba/boxscores/index.fcgi?month=%d&day=%d&year=%d',
                (int) $day->month,
                (int) $day->day,
                (int) $day->year
            )
            : sprintf(
                'https://www.basketball-reference.com/boxscores/?month=%d&day=%d&year=%d',
                (int) $day->month,
                (int) $day->day,
                (int) $day->year
            );

        $indexHtml = $this->getHtml($indexUrl);
        if ($indexHtml === '') {
            return ['game_links' => [], 'players' => []];
        }

        $pattern = $sport === 'WNBA'
            ? '#href="(/wnba/boxscores/\d{8}\w+\.html)"#'
            : '#href="(/boxscores/\d{8}\w+\.html)"#';

        preg_match_all($pattern, $indexHtml, $matches);
        $paths = array_values(array_unique($matches[1] ?? []));
        $players = [];

        foreach ($paths as $path) {
            $url = 'https://www.basketball-reference.com'.$path;
            $html = $this->getHtml($url);
            if ($html === '') {
                continue;
            }

            foreach ($this->parseBoxScorePlayers($html) as $row) {
                $players[] = $row;
            }
        }

        return [
            'game_links' => array_map(
                static fn (string $path): string => 'https://www.basketball-reference.com'.$path,
                $paths
            ),
            'players' => $players,
        ];
    }

    /**
     * @return list<array{name: string, pts: int, ast: int, reb: int, pra: int, source: string}>
     */
    private function parseBoxScorePlayers(string $html): array
    {
        // Basketball-Reference wraps many tables in comments.
        $html = preg_replace('/<!--(.*?)-->/s', '$1', $html) ?? $html;

        preg_match_all(
            '#<tr[^>]*>\s*<t[hd][^>]*data-stat="player"[^>]*>\s*(?:<a[^>]*>([^<]+)</a>|([^<]+))\s*</t[hd]>(.*?)</tr>#si',
            $html,
            $matches,
            PREG_SET_ORDER
        );

        $rows = [];
        $seen = [];

        foreach ($matches as $match) {
            $name = trim(($match[1] !== '' ? $match[1] : $match[2]) ?? '');
            $name = html_entity_decode(strip_tags($name), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($name === '' || preg_match('/^(Starters|Reserves|Team Totals)$/i', $name)) {
                continue;
            }

            $cells = $match[3] ?? '';
            if (! preg_match('#data-stat="pts"[^>]*>([^<]*)<#i', $cells, $ptsMatch)) {
                continue;
            }

            preg_match('#data-stat="ast"[^>]*>([^<]*)<#i', $cells, $astMatch);
            preg_match('#data-stat="trb"[^>]*>([^<]*)<#i', $cells, $rebMatch);

            $pts = (int) trim($ptsMatch[1] ?? '0');
            $ast = (int) trim($astMatch[1] ?? '0');
            $reb = (int) trim($rebMatch[1] ?? '0');
            $key = mb_strtolower($name);

            // Prefer the "Basic" table line; skip duplicates.
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;

            $rows[] = [
                'name' => $name,
                'pts' => $pts,
                'ast' => $ast,
                'reb' => $reb,
                'pra' => $pts + $ast + $reb,
                'source' => 'basketball-reference',
            ];
        }

        return $rows;
    }

    private function getHtml(string $url): string
    {
        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; SportsDataOdds/1.0)',
                    'Accept' => 'text/html',
                ])
                ->get($url);

            if (! $response->successful()) {
                Log::warning('Basketball-Reference fetch failed', [
                    'url' => $url,
                    'status' => $response->status(),
                ]);

                return '';
            }

            return $response->body();
        } catch (\Throwable $e) {
            Log::warning('Basketball-Reference fetch exception', [
                'url' => $url,
                'error' => $e->getMessage(),
            ]);

            return '';
        }
    }
}
