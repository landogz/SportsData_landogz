<?php

namespace Database\Seeders;

use App\Models\WnbaRawGame;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class WnbaRawGamesSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/wnba_raw_games.json');
        if (! is_readable($path)) {
            $this->command?->warn("Skip WnbaRawGamesSeeder: missing {$path}");

            return;
        }

        $rows = json_decode(file_get_contents($path), true);
        if (! is_array($rows)) {
            throw new \RuntimeException('Invalid JSON in wnba_raw_games.json');
        }

        WnbaRawGame::query()->delete();

        $now = now();
        foreach (array_chunk($rows, 400) as $chunk) {
            $insert = [];
            foreach ($chunk as $r) {
                $insert[] = [
                    'team' => $r['team'],
                    'season' => (string) $r['season'],
                    'game_date' => Carbon::parse($r['date'])->format('Y-m-d'),
                    'month' => $r['month'],
                    'opponent' => $r['vs'],
                    'score' => $r['score'] ?? null,
                    'ats' => $r['ats'] ?? null,
                    'ats_result' => $r['ats_result'] ?? null,
                    'ou' => $r['ou'] ?? null,
                    'is_home' => (bool) ($r['home'] ?? false),
                    'is_favorite' => (bool) ($r['fav'] ?? false),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            WnbaRawGame::query()->insert($insert);
        }
    }
}
