<?php

namespace App\Repositories;

use App\Support\MarcFeedStore;
use Illuminate\Support\Facades\DB;

class NbaMarcFeedRepository
{
    public function getDivisionSplits(): array
    {
        $fed = MarcFeedStore::get('nba_division_splits');
        if (is_array($fed) && $fed !== []) {
            return $fed;
        }

        return config('nba_division_splits', []);
    }

    public function putDivisionSplits(array $payload): void
    {
        MarcFeedStore::put('nba_division_splits', $payload);
    }

    public function nba4TodayByTeamPk(): array
    {
        return DB::table('nba4s')
            ->where('game', 'today')
            ->get()
            ->keyBy('team_id')
            ->all();
    }

    public function updateDaysOfWeek(int $nba4TeamPk, array $daysOfWeek): bool
    {
        $row = DB::table('nba4s')->where('team_id', $nba4TeamPk)->where('game', 'today')->first();
        if (! $row) {
            return false;
        }
        $json = json_encode($daysOfWeek);
        if ((string) ($row->DaysOfWeek ?? '') === (string) $json) {
            return false;
        }
        DB::table('nba4s')
            ->where('id', $row->id)
            ->update(['DaysOfWeek' => $json]);

        return true;
    }

    public function updateScheduledGames(int $nba4TeamPk, array $games): bool
    {
        $row = DB::table('nba4s')->where('team_id', $nba4TeamPk)->where('game', 'today')->first();
        if (! $row) {
            return false;
        }
        $json = json_encode($games);
        if ((string) ($row->scheduled_games ?? '') === (string) $json) {
            return false;
        }
        DB::table('nba4s')
            ->where('id', $row->id)
            ->update(['scheduled_games' => $json]);

        return true;
    }
}
