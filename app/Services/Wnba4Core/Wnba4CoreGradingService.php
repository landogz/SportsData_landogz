<?php

namespace App\Services\Wnba4Core;

use App\Models\WnbaRawGame;
use Illuminate\Support\Collection;

class Wnba4CoreGradingService
{
    /**
     * Grade a team row from odds finals (Public% / final_score column).
     * Win = 1 in YTD wins box; Loss = 1 in YTD losses box (MLB board pattern).
     */
    public function statusFromOddsRow(object $row): ?string
    {
        $final = $row->final_score ?? null;
        if ($final === null || $final === '' || (string) $final === 'N/A') {
            return null;
        }

        $gameResult = strtolower((string) ($row->game_result ?? ''));
        if ($gameResult === 'win') {
            return 'Win';
        }
        if ($gameResult === 'loss') {
            return 'Loss';
        }
        if ($gameResult === 'push') {
            return 'Push';
        }

        $ats = trim((string) ($row->ats ?? ''));
        if (preg_match('/\b([WLP])\s*$/i', $ats, $m)) {
            return match (strtoupper($m[1])) {
                'W' => 'Win',
                'L' => 'Loss',
                'P' => 'Push',
                default => null,
            };
        }

        if (preg_match('/^(Ovr|Over|Und|Under)\s/i', $ats)) {
            return 'Loss';
        }

        return null;
    }

    public function statusImage(?string $status): ?string
    {
        if ($status === null || $status === '') {
            return null;
        }

        $path = config('wnba4core.status_images.'.$status);

        return $path ? asset($path) : null;
    }

    /**
     * YTD wins / losses for header boxes (Win = +1 wins, Loss = +1 losses).
     *
     * @return array{wins: int, losses: int}
     */
    public function ytdFromRawGames(string $season): array
    {
        $games = WnbaRawGame::query()
            ->where('season', $season)
            ->whereIn('ats_result', ['W', 'L'])
            ->get(['ats_result']);

        return [
            'wins' => $games->where('ats_result', 'W')->count(),
            'losses' => $games->where('ats_result', 'L')->count(),
        ];
    }

    /**
     * @param  Collection<int, WnbaRawGame>  $games
     * @return array{wins: int, losses: int}
     */
    public function ytdFromCollection(Collection $games): array
    {
        return [
            'wins' => $games->where('ats_result', 'W')->count(),
            'losses' => $games->where('ats_result', 'L')->count(),
        ];
    }
}
