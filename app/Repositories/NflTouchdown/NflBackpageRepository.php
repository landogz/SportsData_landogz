<?php

namespace App\Repositories\NflTouchdown;

use Illuminate\Support\Facades\DB;

class NflBackpageRepository
{
    public function gameKey(int $year): string
    {
        return 'backpage_' . $year;
    }

    public function findByYear(int $year): ?object
    {
        return DB::table('nfl4s')
            ->where('team_id', 0)
            ->where('game', $this->gameKey($year))
            ->first();
    }

    /** Legacy shared row used before year-scoped backpage. */
    public function findLegacyToday(): ?object
    {
        return DB::table('nfl4s')
            ->where('team_id', 0)
            ->where('game', 'today')
            ->first();
    }

    /**
     * @return list<int>
     */
    public function listStoredYears(): array
    {
        $games = DB::table('nfl4s')
            ->where('team_id', 0)
            ->where('game', 'like', 'backpage_%')
            ->pluck('game')
            ->all();

        $years = [];
        foreach ($games as $game) {
            if (preg_match('/^backpage_(\d{4})$/', (string) $game, $m)) {
                $years[] = (int) $m[1];
            }
        }

        sort($years);

        return array_values(array_unique($years));
    }

    public function upsert(int $year, string $json): void
    {
        $game = $this->gameKey($year);
        $exists = DB::table('nfl4s')
            ->where('team_id', 0)
            ->where('game', $game)
            ->exists();

        if ($exists) {
            DB::table('nfl4s')
                ->where('team_id', 0)
                ->where('game', $game)
                ->update([
                    'favs' => $json,
                    'updated_at' => now(),
                ]);

            return;
        }

        DB::table('nfl4s')->insert([
            'team_id' => 0,
            'game' => $game,
            'favs' => $json,
            'Active' => 'no',
            'line' => null,
            'home' => null,
            'away' => null,
            'day' => null,
            'dogs' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
