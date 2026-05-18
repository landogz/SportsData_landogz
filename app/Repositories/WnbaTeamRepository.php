<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class WnbaTeamRepository
{
    public function forWnbaLeague(): Collection
    {
        return DB::table('teams')
            ->where('league_id', 8)
            ->where('sport_id', 2)
            ->whereNotNull('team_name')
            ->where('team_name', '!=', '')
            ->orderBy('team_name')
            ->get([
                'id',
                'team_id',
                'team_name',
                'team_fullname',
                'team_abbreviation',
                'logo',
            ]);
    }
}
