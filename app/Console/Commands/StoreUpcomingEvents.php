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

        $records = DB::table('odds as od1')
            ->leftJoin('scores as sc', 'od1.event_id', '=', 'sc.event_id')
            ->leftJoin('teams as t1', 'od1.team_id', '=', 't1.team_id')
            ->leftJoin('odds as od2', function ($join) {
                $join->on('od1.event_id', '=', 'od2.event_id')
                     ->on('od1.team_id', '!=', 'od2.team_id');
            })
            ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
            ->select([
                // TEAM NAME BUILDER
                DB::raw("
                    CASE 
                        WHEN od1.side = 'HOME' 
                            THEN CONCAT('@ ', t1.team_name,
                                CASE WHEN t1.team_information = t2.team_information THEN ' •' ELSE '' END
                            )
                        ELSE CONCAT(
                                UPPER(t1.team_name),
                                CASE WHEN t1.team_information = t2.team_information THEN ' •' ELSE '' END
                        )
                    END AS team_name
                "),

                // SU
                DB::raw("
        CASE
        -- no score / not played
        WHEN sc.home_score IS NULL
          OR sc.away_score IS NULL
          OR (sc.home_score = 0 AND sc.away_score = 0)
        THEN ''

        -- HOME team actually WON → reversed = L
        WHEN od1.side = 'HOME'
         AND sc.home_score > sc.away_score
        THEN 'L'

        -- AWAY team actually WON → reversed = L
        WHEN od1.side = 'AWAY'
         AND sc.away_score > sc.home_score
        THEN 'L'

        -- otherwise (team actually lost) → reversed = W
        ELSE 'W'
        END AS straight_up_result
                "),

                // PF-PA
                DB::raw("
                    CASE 
                        WHEN sc.home_score IS NULL OR sc.away_score IS NULL THEN ''
                        WHEN od1.side = 'HOME' THEN CONCAT(sc.away_score, '-', sc.home_score)
                        WHEN od1.side = 'AWAY' THEN CONCAT(sc.home_score, '-', sc.away_score)
                        ELSE ''
                    END AS points_summary
                "),

                // Game line
                DB::raw("TRUNCATE((od1.game * -1), 0) AS game_line"),

                // O/U RESULT
              DB::raw("
    CASE
        WHEN sc.away_score IS NULL OR sc.home_score IS NULL THEN ''

        WHEN CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)) > (sc.away_score + sc.home_score)
            THEN CONCAT(
                FLOOR(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2))),
                CASE 
                    WHEN MOD(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)), 1) = 0
                        THEN ''
                        ELSE CHAR(39)
                END,
                ' OVR'
            )

        WHEN CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)) < (sc.away_score + sc.home_score)
            THEN CONCAT(
                FLOOR(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2))),
                CASE 
                    WHEN MOD(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)), 1) = 0
                        THEN ''
                        ELSE CHAR(39)
                END,
                ' Und'
            )

        WHEN CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)) = (sc.away_score + sc.home_score)
            THEN CONCAT(
                FLOOR(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2))),
                CASE 
                    WHEN MOD(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)), 1) = 0
                        THEN ''
                        ELSE CHAR(39)
                END,
                ' Tie'
            )

        ELSE ''
    END AS over_under_result
"),


                DB::raw("'' AS RH"),
                DB::raw("'' AS DF"),

                // WLP
                DB::raw("
                    CASE
                        WHEN (
                            CONCAT(
                                CASE WHEN od1.side = 'AWAY' THEN 'H' ELSE 'R' END,
                                CASE WHEN od1.game > 0 THEN 'F' WHEN od1.game < 0 THEN 'D' ELSE '' END,
                                CASE
                                    WHEN od1.side = 'HOME' AND (sc.home_score - sc.away_score + od1.game) > 0 THEN 'L'
                                    WHEN od1.side = 'AWAY' AND (sc.away_score - sc.home_score + od1.game) > 0 THEN 'L'
                                    WHEN ABS(sc.home_score - sc.away_score + od1.game) < 0.5 THEN 'P'
                                    ELSE 'W'
                                END
                            ) = 'RDW'
                            AND (
                                CASE 
                                    WHEN (sc.home_score + sc.away_score) = 0 THEN ''
                                    WHEN od1.side = 'HOME' AND sc.home_score > sc.away_score THEN 'L'
                                    WHEN od1.side = 'AWAY' AND sc.home_score < sc.away_score THEN 'L'
                                    ELSE 'W'
                                END
                            ) = 'W'
                        )
                        THEN 'ADW'
                        ELSE CONCAT(
                            CASE WHEN od1.side = 'AWAY' THEN 'H' ELSE 'R' END,
                            CASE WHEN od1.game > 0 THEN 'F' WHEN od1.game < 0 THEN 'D' ELSE '' END,
                            CASE
                                WHEN od1.side = 'HOME' AND (sc.home_score - sc.away_score + od1.game) > 0 THEN 'L'
                                WHEN od1.side = 'AWAY' AND (sc.away_score - sc.home_score + od1.game) > 0 THEN 'L'
                                WHEN ABS(sc.home_score - sc.away_score + od1.game) < 0.5 THEN 'P'
                                ELSE 'W'
                            END
                        )
                    END AS WLP
                "),

                'od1.team_id',
                'od1.event_id',
                'od1.event_datetime_input',
                'od1.league_id',
                'od1.rvng',
            ])
            ->whereIn('od1.league_id', [1, 2])
            ->get();

 

        $now = Carbon::now();

        foreach ($records as $record) {

            DB::table('upcoming_events')->updateOrInsert(
                [
                    'event_id' => $record->event_id,
                    'team_id'  => $record->team_id,
                ],
                [
                    'team_name'  => $record->team_name ?? '',
                    'su'         => $record->straight_up_result ?? '',
                    'pf_pa'      => $record->points_summary ?? '',
                    'line'       => $record->game_line ?? '',
                    'ou'         => $record->over_under_result ?? '',
                    'role'       => ($record->RH ?? '') . ($record->DF ?? '') . ($record->WLP ?? ''),
                    'game_date'  => $record->event_datetime_input
                                        ? Carbon::parse($record->event_datetime_input)
                                        : null,
                    'league'     => $record->league_id,
                    'rvng'       => $record->rvng,
                    'updated_at'  => Carbon::now(),
                ]
            );
        }
//shjghjg
        $this->info('✅ Upcoming events table updated successfully.');
    }
}
