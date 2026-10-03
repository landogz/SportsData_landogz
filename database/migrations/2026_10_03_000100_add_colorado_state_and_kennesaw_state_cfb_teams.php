<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Colorado State and Kennesaw State are current FBS programs but were missing
 * from the teams table, so Marc's CFB schedule left those games unresolved.
 * Add them as CFB (league 2, sport 1) with the helmet art already shipped
 * under img/CFB_Helmets. Idempotent so it is safe to re-run.
 */
return new class extends Migration
{
    private const TEAMS = [
        [
            'team_id' => 6190,
            'team_name' => 'Colorado St',
            'team_abbreviation' => 'CSU',
            'team_fullname' => 'Colorado State',
            'logo' => 'img/CFB_Helmets/coloradost.png',
        ],
        [
            'team_id' => 6191,
            'team_name' => 'Kennesaw St',
            'team_abbreviation' => 'KEN',
            'team_fullname' => 'Kennesaw State',
            'logo' => 'img/CFB_Helmets/kennesawstate.png',
        ],
    ];

    public function up(): void
    {
        foreach (self::TEAMS as $team) {
            if (DB::table('teams')->where('team_id', $team['team_id'])->exists()) {
                continue;
            }
            DB::table('teams')->insert($team + [
                'sport_id' => 1,
                'league_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('teams')
            ->whereIn('team_id', array_column(self::TEAMS, 'team_id'))
            ->where('league_id', 2)
            ->delete();
    }
};
