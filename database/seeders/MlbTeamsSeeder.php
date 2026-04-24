<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seed mlb_teams from the master `teams` table.
 *
 * Picks the 30 MLB franchises using:
 *   sport_id = 3  (Baseball)
 *   league_id = 5 (MLB)
 *   team_information LIKE '% - %'  (has a "league - division" value,
 *                                    which filters out the duplicate
 *                                    nickname rows and international teams)
 */
class MlbTeamsSeeder extends Seeder
{
    public function run()
    {
        // The 30 MLB franchises live in team_id range 1274..1303.
        $rows = DB::table('teams')
            ->leftJoin('teams_name', 'teams.team_id', '=', 'teams_name.team_id')
            ->where('teams.sport_id', 3)
            ->where('teams.league_id', 5)
            ->whereBetween('teams.team_id', [1274, 1303])
            ->where('teams.team_information', 'like', '% - %')
            ->orderBy('teams.team_abbreviation')
            ->select('teams.*', 'teams_name.team_nickname')
            ->get();

        // Wipe out any prior bad rows (e.g. from earlier seeder versions).
        DB::table('mlb_teams')
            ->whereNotIn('team_id', $rows->pluck('team_abbreviation')->map(fn ($a) => strtoupper(trim($a)))->all())
            ->delete();

        foreach ($rows as $row) {
            $abbr = strtoupper(trim($row->team_abbreviation));
            if ($abbr === '' || $abbr === 'Z') {
                continue;
            }

            // team_information is e.g. "american - east" or "national - west"
            [$league, $division] = array_pad(
                array_map('trim', explode('-', $row->team_information, 2)),
                2,
                null
            );

            $conference = strtolower($league) === 'national' ? 'NL' : 'AL';
            $divisionLabel = $division
                ? $conference . ' ' . ucfirst(strtolower($division))
                : null;

            $logoPath = $row->logo ? '/' . ltrim($row->logo, '/') : "/img/mlblogo/{$abbr}.png";

            DB::table('mlb_teams')->updateOrInsert(
                ['team_id' => $abbr],
                [
                    'name'          => $row->team_fullname ?: $row->team_name,
                    'team_nickname' => $row->team_nickname ?: $row->team_name,
                    'abbreviation'  => $abbr,
                    'logo_path'     => $logoPath,
                    'division'      => $divisionLabel,
                    'conference'    => $conference,
                ]
            );
        }

        $this->command->info('mlb_teams rows: ' . DB::table('mlb_teams')->count());
    }
}
