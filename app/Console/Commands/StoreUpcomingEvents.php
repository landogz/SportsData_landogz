<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StoreUpcomingEvents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Run with: php artisan store:upcoming_events
     */
    protected $signature = 'store:upcoming_events';

    /**
     * The console command description.
     */
    protected $description = 'Store odds and scores into upcoming_events table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Fetching odds and scores...');

        $records = DB::table('odds as odds_data')
            ->leftJoin('scores', 'odds_data.event_id', '=', 'scores.event_id')
            ->leftJoin('teams', 'odds_data.team_id', '=', 'teams.team_id')
            ->select([
               DB::raw("
            CASE 
                WHEN odds2.side = 'HOME' THEN CONCAT('@ ', teams1.team_name,  CASE 
                    WHEN teams1.team_information = (
                    SELECT t2.team_information
                    FROM odds AS od2
                    JOIN teams AS t2 ON t2.team_id = od2.team_id
                    WHERE od2.event_id = odds2.event_id
                      AND od2.team_id != odds2.team_id
                    LIMIT 1
                ) THEN ' •'
                ELSE ''
            END)
                ELSE CONCAT(
                UPPER(teams1.team_name),
            CASE 
                    WHEN teams1.team_information = (
                    SELECT t2.team_information
                    FROM odds AS od2
                    JOIN teams AS t2 ON t2.team_id = od2.team_id
                    WHERE od2.event_id = odds2.event_id
                      AND od2.team_id != odds2.team_id
                    LIMIT 1
                ) THEN ' •'
                ELSE ''
            END
        )
    END AS team_name
                    "),
                DB::raw("
                    CASE 
                        WHEN (scores.home_score + scores.away_score) = 0 THEN ''
                        WHEN odds_data.side = 'HOME' AND scores.home_score > scores.away_score THEN 'L'
                        WHEN odds_data.side = 'AWAY' AND scores.away_score > scores.home_score THEN 'L'
                        ELSE 'W'
                    END AS straight_up_result
                "),
                DB::raw("
                    CASE 
                        WHEN scores.home_score IS NULL OR scores.away_score IS NULL THEN ''
                        WHEN odds_data.side = 'HOME' THEN CONCAT(scores.away_score, '-', scores.home_score)
                        WHEN odds_data.side = 'AWAY' THEN CONCAT(scores.home_score, '-', scores.away_score)
                        ELSE ''
                    END AS points_summary
                "),
                DB::raw("TRUNCATE((odds_data.game * -1), 0) AS game_line"),
                DB::raw("
                    CASE
                        WHEN scores.away_score IS NULL OR scores.home_score IS NULL THEN ''
                        WHEN CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)) > (scores.away_score + scores.home_score)
                            THEN CONCAT(SUBSTRING(odds_data.ov_un, 2), ' Und')
                        WHEN CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)) < (scores.away_score + scores.home_score)
                            THEN CONCAT(SUBSTRING(odds_data.ov_un, 2), ' OVR')
                        WHEN CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)) = (scores.away_score + scores.home_score)
                            THEN CONCAT(SUBSTRING(odds_data.ov_un, 2), ' Tie')
                        ELSE ''
                    END AS over_under_result
                "),
                DB::raw("'' AS RH"),
                DB::raw("'' AS DF"),
                DB::raw("
                    CASE
                        WHEN (
                            CONCAT(
                                CASE 
                                    WHEN odds_data.side = 'AWAY' THEN 'H' 
                                    ELSE 'R' 
                                END,
                                CASE 
                                    WHEN odds_data.game > 0 THEN 'F' 
                                    WHEN odds_data.game < 0 THEN 'D' 
                                    ELSE '' 
                                END,
                                CASE 
                                    WHEN odds_data.side = 'HOME' 
                                        AND (scores.home_score - scores.away_score + odds_data.game) > 0 THEN 'L'
                                    WHEN odds_data.side = 'AWAY' 
                                        AND (scores.away_score - scores.home_score + odds_data.game) > 0 THEN 'L'
                                    WHEN ABS(scores.home_score - scores.away_score + odds_data.game) < 0.5 THEN 'P'
                                    ELSE 'W'
                                END
                            ) = 'RDW'
                            AND (
                                CASE 
                                    WHEN (scores.home_score + scores.away_score) = 0 THEN ''
                                    WHEN odds_data.side = 'HOME' AND scores.home_score > scores.away_score THEN 'L'
                                    WHEN odds_data.side = 'AWAY' AND scores.home_score < scores.away_score THEN 'L'
                                    ELSE 'W'
                                END
                            ) = 'W'
                        )
                        THEN 'ADW'
                        ELSE CONCAT(
                            CASE 
                                WHEN odds_data.side = 'AWAY' THEN 'H' 
                                ELSE 'R' 
                            END,
                            CASE 
                                WHEN odds_data.game > 0 THEN 'F' 
                                WHEN odds_data.game < 0 THEN 'D' 
                                ELSE '' 
                            END,
                            CASE 
                                WHEN odds_data.side = 'HOME' 
                                    AND (scores.home_score - scores.away_score + odds_data.game) > 0 THEN 'L'
                                WHEN odds_data.side = 'AWAY' 
                                    AND (scores.away_score - scores.home_score + odds_data.game) > 0 THEN 'L'
                                WHEN ABS(scores.home_score - scores.away_score + odds_data.game) < 0.5 THEN 'P'
                                ELSE 'W'
                            END
                        )
                    END AS WLP
                "),
                'odds_data.team_id',
                'odds_data.event_id',
                'odds_data.event_datetime_input',
                'odds_data.league_id',
                'odds_data.rvng',
            ])
            ->whereIn('odds_data.league_id', [1, 2])
            ->get();

        $this->info('📊 Found ' . $records->count() . ' records.');

        $now = Carbon::now();

        foreach ($records as $record) {
  DB::table('upcoming_events')->updateOrInsert(
    [
        'event_id' => $record->event_id,
        'team_id'  => $record->team_id,
    ],
    [
        'team_name'  => $record->team_name,
        'su'         => $record->straight_up_result,
        'pf_pa'      => $record->points_summary,
        'line'       => $record->game_line,
        'ou'         => $record->over_under_result,
        'role'       => $record->RH . $record->DF . $record->WLP,
        'game_date'  => Carbon::parse($record->event_datetime_input)->format('Y-m-d H:i:s'),
        'league'     => $record->league_id,
        'rvng'       => $record->rvng,
        'updated_at' => $now,
        'created_at' => $now, // ✅ handles new inserts cleanly
    ]
);
        }

        $this->info('✅ Upcoming events table updated successfully.');
    }
}
