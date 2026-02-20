<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class NbaFetchGames extends Command
{
    protected $signature = 'nba:fetch-games';

    protected $description = 'Fetch NBA final, upcoming, and next single game';

    public function handle()
    {
        $this->fetchFinalGames();
        $this->fetchUpcomingGames();
        $this->fetchNextSingleGame();

        $this->info('NBA FINAL, UPCOMING, and NEXT SINGLE game processed.');
    }

    /**
     * =========================
     * FINAL GAMES
     * =========================
     */
    private function fetchFinalGames()
    {
        $records = DB::table('odds as od1')
            ->leftJoin('scores as sc', 'od1.event_id', '=', 'sc.event_id')
            ->join('teams as t1', function ($join) {
                $join->on('od1.team_id', '=', 't1.team_id')
                     ->where('t1.league_id', '=', 3)
                     ->where('t1.sport_id', '=', 2);
            })
            ->leftJoin('odds as od2', function ($join) {
                $join->on('od1.event_id', '=', 'od2.event_id')
                     ->on('od1.team_id', '!=', 'od2.team_id');
            })
            ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
            ->select([
                'od1.event_id',
                't1.team_name',
                't1.id as teams_id',
                'od1.team_id',
                'od1.side',
                'sc.home_score',
                'sc.away_score',

                DB::raw("
                    CASE 
                        WHEN od2.side = 'HOME'
                            THEN CONCAT('@ ', t2.team_name,
                                CASE WHEN t2.team_information = t1.team_information THEN ' •' ELSE '' END
                            )
                        ELSE CONCAT(
                            UPPER(t2.team_name),
                            CASE WHEN t1.team_information = t2.team_information THEN ' •' ELSE '' END
                        )
                    END AS opponent
                "),

                DB::raw("
                    CASE
                        WHEN sc.home_score IS NULL
                          OR sc.away_score IS NULL
                          OR (sc.home_score = 0 AND sc.away_score = 0)
                        THEN ''
                        WHEN od1.side = 'HOME' AND sc.home_score > sc.away_score THEN 'W'
                        WHEN od1.side = 'HOME' AND sc.home_score < sc.away_score THEN 'L'
                        WHEN od1.side = 'AWAY' AND sc.away_score > sc.home_score THEN 'W'
                        WHEN od1.side = 'AWAY' AND sc.away_score < sc.home_score THEN 'L'
                        ELSE 'P'
                    END AS straight_up_result
                "),

                DB::raw("
                    CASE 
                        WHEN sc.home_score IS NULL OR sc.away_score IS NULL THEN ''
                        WHEN od1.side = 'AWAY' THEN CONCAT(sc.away_score, '-', sc.home_score)
                        WHEN od1.side = 'HOME' THEN CONCAT(sc.home_score, '-', sc.away_score)
                        ELSE ''
                    END AS points_summary
                "),

                DB::raw("TRUNCATE(od1.game, 0) AS game_line"),

                DB::raw("
                    CASE
                        WHEN sc.away_score IS NULL OR sc.home_score IS NULL THEN ''
                        WHEN (sc.away_score + sc.home_score)
                             > CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2))
                            THEN 'OVR'
                        WHEN (sc.away_score + sc.home_score)
                             < CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2))
                            THEN 'UND'
                        ELSE 'TIE'
                    END AS over_under_result
                "),

                DB::raw("
                    CONCAT(
                        CASE WHEN od1.side = 'AWAY' THEN 'R' ELSE 'H' END,
                        CASE WHEN od1.game < 0 THEN 'F' ELSE 'D' END,
                        CASE
                            WHEN od1.side = 'HOME' AND (sc.home_score - sc.away_score + od1.game) > 0 THEN 'W'
                            WHEN od1.side = 'AWAY' AND (sc.away_score - sc.home_score + od1.game) > 0 THEN 'W'
                            WHEN ABS(sc.home_score - sc.away_score + od1.game) < 0.5 THEN 'P'
                            ELSE 'L'
                        END
                    ) AS WLP
                "),

                'od1.event_datetime_input',
                'od1.league_id',
                'od1.rvng',
            ])
            ->where('od1.league_id', 3)
            ->where('sc.description', 'FINAL')
            ->get();

        foreach ($records as $record) {
            $this->storeGame($record, 'scheduled_games');
        }
    }

    /**
     * =========================
     * UPCOMING GAMES (ALL)
     * =========================
     */
    private function fetchUpcomingGames()
    {
        $records = DB::table('odds as od1')
            ->join('teams as t1', function ($join) {
                $join->on('od1.team_id', '=', 't1.team_id')
                     ->where('t1.league_id', '=', 3)
                     ->where('t1.sport_id', '=', 2);
            })
            ->leftJoin('odds as od2', function ($join) {
                $join->on('od1.event_id', '=', 'od2.event_id')
                     ->on('od1.team_id', '!=', 'od2.team_id');
            })
            ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
            ->select([
                'od1.event_id',
                't1.team_name',
                't1.id as teams_id',
                'od1.team_id',
                'od1.side',

                DB::raw("
                    CASE 
                        WHEN od2.side = 'HOME'
                            THEN CONCAT('@ ', t2.team_name,
                                CASE WHEN t2.team_information = t1.team_information THEN ' •' ELSE '' END
                            )
                        ELSE CONCAT(
                            UPPER(t2.team_name),
                            CASE WHEN t1.team_information = t2.team_information THEN ' •' ELSE '' END
                        )
                    END AS opponent
                "),

                DB::raw("'' AS straight_up_result"),
                DB::raw("'' AS points_summary"),
                DB::raw("TRUNCATE(od1.game, 0) AS game_line"),
                DB::raw("SUBSTRING(od1.ov_un, 2) AS over_under_result"),

                DB::raw("
                    CONCAT(
                        CASE WHEN od1.side = 'AWAY' THEN 'R' ELSE 'H' END,
                        CASE WHEN od1.game < 0 THEN 'F' ELSE 'D' END
                    ) AS WLP
                "),

                'od1.event_datetime_input',
                'od1.league_id',
                'od1.rvng',
            ])
            ->where('od1.league_id', 3)
            ->where('od1.event_datetime_input', '>', now())
            ->get();

        foreach ($records as $record) {
            $this->storeGame($record, 'scheduled_nextgames');
        }
    }

    /**
     * =========================
     * NEXT SINGLE UPCOMING GAME
     * =========================
     */
    private function fetchNextSingleGame()
    {
        $records = DB::table('odds as od1')
            ->join('teams as t1', function ($join) {
                $join->on('od1.team_id', '=', 't1.team_id')
                     ->where('t1.league_id', '=', 3)
                     ->where('t1.sport_id', '=', 2);
            })
            ->leftJoin('odds as od2', function ($join) {
                $join->on('od1.event_id', '=', 'od2.event_id')
                     ->on('od1.team_id', '!=', 'od2.team_id');
            })
            ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
            ->select([
                'od1.event_id',
                't1.team_name',
                't1.id as teams_id',
                'od1.team_id',
                'od1.side',

                DB::raw("
                    CASE 
                        WHEN od2.side = 'HOME'
                            THEN CONCAT('@ ', t2.team_name,
                                CASE WHEN t2.team_information = t1.team_information THEN ' •' ELSE '' END
                            )
                        ELSE CONCAT(
                            UPPER(t2.team_name),
                            CASE WHEN t1.team_information = t2.team_information THEN ' •' ELSE '' END
                        )
                    END AS opponent
                "),

                DB::raw("TRUNCATE(od1.game, 0) AS game_line"),
                DB::raw("SUBSTRING(od1.ov_un, 2) AS over_under_result"),

                DB::raw("
                    CONCAT(
                        CASE WHEN od1.side = 'AWAY' THEN 'R' ELSE 'H' END,
                        CASE WHEN od1.game < 0 THEN 'F' ELSE 'D' END
                    ) AS WLP
                "),

                'od1.event_datetime_input',
                'od1.league_id',
                'od1.rvng',
            ])
            ->where('od1.league_id', 3)
            ->where('od1.event_datetime_input', '>', now())
            ->orderBy('od1.event_datetime_input', 'asc')
            ->get();

        foreach ($records as $record) {
            $this->storeSingleGame($record);
        }
    }

    /**
     * =========================
     * SHARED STORAGE (nba4s)
     * =========================
     */
    private function storeGame($record, string $column)
    {
        $teamId  = (int) ($record->teams_id ?? $record->team_id);
        $eventId = (string) $record->event_id;

        $game = [
            'team_name'          => $record->team_name,
            'side'               => $record->side,
            'opponent'           => $record->opponent,
            'straight_up_result' => $record->straight_up_result,
            'points_summary'     => $record->points_summary,
            'game_line'          => (float) $record->game_line,
            'over_under_result'  => $record->over_under_result,
            'WLP'                => $record->WLP,
            'event_datetime'     => $record->event_datetime_input,
            'league_id'          => (int) $record->league_id,
            'rvng'               => $record->rvng,
        ];

        DB::transaction(function () use ($teamId, $eventId, $game, $column) {

            $row = DB::table('nba4s')
                ->where('team_id', $teamId)
                ->where('game', 'today')
                ->lockForUpdate()
                ->first();

            $games = $row && $row->$column
                ? json_decode($row->$column, true)
                : [];

            if (isset($games[$eventId])) {
                return;
            }

            $games[$eventId] = $game;

            if ($row) {
                DB::table('nba4s')
                    ->where('team_id', $teamId)
                    ->where('game', 'today')
                    ->update([
                        $column => json_encode($games, JSON_UNESCAPED_UNICODE),
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('nba4s')->insert([
                    'team_id' => $teamId,
                    $column   => json_encode([$eventId => $game], JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    /**
     * =========================
     * STORE NEXT SINGLE GAME
     * =========================
     */
private function storeSingleGame($record)
{
    $teamId  = (int) ($record->teams_id ?? $record->team_id);
    $eventId = (string) $record->event_id;

    $game = [
        'team_name'      => $record->team_name,
        'side'           => $record->side,
        'opponent'       => $record->opponent,
        'game_line'      => (float) $record->game_line,
        'over_under'     => $record->over_under_result,
        'WLP'            => $record->WLP,
        'event_datetime' => $record->event_datetime_input,
        'league_id'      => (int) $record->league_id,
        'rvng'           => $record->rvng,
    ];

    DB::table('nextsinglegame')
        ->updateOrInsert(
            [
                'team_id' => $teamId,
                'game'    => 'today',
            ],
            [
                'games'      => json_encode([$eventId => $game], JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]
        );
}
}
