<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class CbbScheduleImportRepository
{
    public function findTodayByTeamPk(int $cbb4TeamPk): ?object
    {
        return DB::table('cbb4s')->where('team_id', $cbb4TeamPk)->where('game', 'today')->first();
    }

    public function saveScheduledGames(int $cbb4TeamPk, array $games): bool
    {
        $row = $this->findTodayByTeamPk($cbb4TeamPk);
        if (! $row) {
            return false;
        }
        $json = json_encode($games);
        if ((string) ($row->scheduled_games ?? '') === (string) $json) {
            return false;
        }
        DB::table('cbb4s')->where('id', $row->id)->update(['scheduled_games' => $json]);

        return true;
    }
}
