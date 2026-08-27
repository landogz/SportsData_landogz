<?php

namespace App\Repositories\TwominutesMatrix;

use Illuminate\Support\Facades\DB;

class TwominutesMatrixPrefsRepository
{
    public function getCriteria(int $userId, string $sport, ?string $gameDate, string $team): ?string
    {
        $row = DB::table('user_matrix_prefs')
            ->where('user_id', $userId)
            ->where('sport', $sport)
            ->where('team', strtoupper(trim($team)))
            ->where('pref_key', 'criteria')
            ->where(function ($q) use ($gameDate) {
                if ($gameDate) {
                    $q->whereDate('game_date', $gameDate);
                } else {
                    $q->whereNull('game_date');
                }
            })
            ->value('pref_value');

        return is_string($row) ? $row : null;
    }

    /**
     * @return array<string, string> team => text
     */
    public function mapForSlate(int $userId, string $sport, ?string $gameDate): array
    {
        $q = DB::table('user_matrix_prefs')
            ->where('user_id', $userId)
            ->where('sport', $sport)
            ->where('pref_key', 'criteria');

        if ($gameDate) {
            $q->whereDate('game_date', $gameDate);
        } else {
            $q->whereNull('game_date');
        }

        $out = [];
        foreach ($q->get(['team', 'pref_value']) as $row) {
            $out[strtoupper((string) $row->team)] = (string) ($row->pref_value ?? '');
        }

        return $out;
    }

    public function upsertCriteria(int $userId, string $sport, ?string $gameDate, string $team, string $text): void
    {
        $team = strtoupper(trim($team));
        $existing = DB::table('user_matrix_prefs')
            ->where('user_id', $userId)
            ->where('sport', $sport)
            ->where('team', $team)
            ->where('pref_key', 'criteria')
            ->where(function ($q) use ($gameDate) {
                if ($gameDate) {
                    $q->whereDate('game_date', $gameDate);
                } else {
                    $q->whereNull('game_date');
                }
            })
            ->first();

        $payload = [
            'pref_value' => $text,
            'updated_at' => now(),
        ];

        if ($existing) {
            DB::table('user_matrix_prefs')->where('id', $existing->id)->update($payload);

            return;
        }

        DB::table('user_matrix_prefs')->insert([
            'user_id' => $userId,
            'sport' => $sport,
            'game_date' => $gameDate,
            'team' => $team,
            'pref_key' => 'criteria',
            'pref_value' => $text,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function deleteCriteria(int $userId, string $sport, ?string $gameDate, string $team): void
    {
        $team = strtoupper(trim($team));
        DB::table('user_matrix_prefs')
            ->where('user_id', $userId)
            ->where('sport', $sport)
            ->where('team', $team)
            ->where('pref_key', 'criteria')
            ->where(function ($q) use ($gameDate) {
                if ($gameDate) {
                    $q->whereDate('game_date', $gameDate);
                } else {
                    $q->whereNull('game_date');
                }
            })
            ->delete();
    }
}
