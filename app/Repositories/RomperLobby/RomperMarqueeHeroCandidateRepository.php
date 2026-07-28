<?php

namespace App\Repositories\RomperLobby;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;

class RomperMarqueeHeroCandidateRepository
{
    private const TIMEOUT = 3;

    /**
     * Fetch scoreboards + news for many leagues in parallel.
     *
     * @param  array<int, array{key: string, sport: string, league: string, label: string}>  $leagues
     * @return array{scoreboards: array<string, array|null>, news: array<string, array|null>}
     */
    public function fetchAll(array $leagues, string $dateYmd): array
    {
        $scoreboards = [];
        $news = [];

        try {
            $responses = Http::pool(function (Pool $pool) use ($leagues, $dateYmd) {
                $requests = [];
                foreach ($leagues as $league) {
                    $key = $league['key'];
                    $sport = $league['sport'];
                    $slug = $league['league'];
                    $requests["sb_{$key}"] = $pool
                        ->as("sb_{$key}")
                        ->timeout(self::TIMEOUT)
                        ->connectTimeout(2)
                        ->acceptJson()
                        ->get("https://site.api.espn.com/apis/site/v2/sports/{$sport}/{$slug}/scoreboard", [
                            'dates' => $dateYmd,
                        ]);
                    $requests["news_{$key}"] = $pool
                        ->as("news_{$key}")
                        ->timeout(self::TIMEOUT)
                        ->connectTimeout(2)
                        ->acceptJson()
                        ->get("https://site.api.espn.com/apis/site/v2/sports/{$sport}/{$slug}/news", [
                            'limit' => 25,
                        ]);
                }

                return $requests;
            });
        } catch (\Throwable $e) {
            // Network/DNS down — caller falls back to stock photos.
            return ['scoreboards' => [], 'news' => []];
        }

        foreach ($leagues as $league) {
            $key = $league['key'];
            $scoreboards[$key] = $this->jsonFromPool($responses["sb_{$key}"] ?? null);
            $news[$key] = $this->jsonFromPool($responses["news_{$key}"] ?? null);
        }

        return [
            'scoreboards' => $scoreboards,
            'news' => $news,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function jsonFromPool(mixed $response): ?array
    {
        try {
            if (! is_object($response) || ! method_exists($response, 'successful')) {
                return null;
            }
            if (! $response->successful()) {
                return null;
            }
            $json = $response->json();

            return is_array($json) ? $json : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
