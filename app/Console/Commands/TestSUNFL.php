<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TestSUNFL extends Command
{
    protected $signature = 'sunfl:test';
    protected $description = 'Run SUNFL stats update';

    public function handle()
    {
        $records = DB::table('odds as od1')
            ->select([
                'od1.id',
                'od1.side',
                'od1.event_id',
                'od1.team_id as team1',
                'od2.team_id as team2',
                't1.team_information as conf1',
                't2.team_information as conf2',
                DB::raw("
                    CASE 
                        WHEN t1.team_information = t2.team_information 
                            THEN 1 
                        ELSE 0 
                    END AS same_conference
                "),
                DB::raw("
                    CASE 
                        WHEN (sc.home_score + sc.away_score) IS NULL THEN ''
                        WHEN (sc.home_score IS NULL OR sc.away_score IS NULL) THEN 'NULL'
                        WHEN od1.side = 'HOME' AND sc.home_score > sc.away_score THEN 'W'
                        WHEN od1.side = 'AWAY' AND sc.away_score > sc.home_score THEN 'W'
                        ELSE 'L'
                    END AS SU
                "),
                DB::raw("
                    CASE 
                        WHEN od1.game < 0 THEN 'F'
                        WHEN od1.game = 0 THEN 'Pk'
                        ELSE 'D'
                    END AS Line
                "),
                'sc.*', 
                'nfl.BoxesData', 
                'nfl.last_event_id',
            ])
            ->leftJoin('teams as t1', 'od1.team_id', '=', 't1.team_id')
            ->join('odds as od2', function ($join) {
                $join->on('od1.event_id', '=', 'od2.event_id');
            })
            ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
            ->leftJoin('scores as sc', 'od1.event_id', '=', 'sc.event_id')
            ->leftJoin('nfl4s_test as nfl', 't1.team_id', '=', 'nfl.team_id')
            ->whereColumn('od1.team_id', '!=', 'od2.team_id')
            ->where('od1.league_id', 1)
            ->where('sc.description', 'FINAL')
            ->get();

        foreach ($records as $record) {
            $SU = trim($record->SU);

            $box = json_decode($record->BoxesData, true);

            if (!$box) {
                $box = [
                    "all_foes" => [
                        "home" => null,
                        "h_fav" => null,
                        "h_dog" => null,
                        "h_conf" => null,
                        "away" => null,
                        "a_fav" => null,
                        "a_dog" => null,
                        "a_conf" => null,
                        "hm_off_away" => null,
                        "second_bb_home" => null,
                        "aw_off_home" => null,
                        "second_bb_away" => null,
                    ],
                    "division_data" => [
                        "h_favs" => null,
                        "h_dogs" => null,
                        "h_vrvg" => null,
                        "a_favs" => null,
                        "a_dogs" => null,
                        "a_wrvg" => null,
                        "before_div" => null,
                        "second_bb_div" => null,
                        "after_div" => null,
                    ]
                    // ,
                    // "q3" => [
                    //     "title" => "Q4 • ATS RESULTS GAMES 13-17 • 2021",
                    //     "home" => "5-6",
                    //     "away" => "2-6",
                    //     "favs" => "3-5",
                    //     "dogs" => "4-7"
                    // ]
                ];
            }

            // APPLY HOME/AWAY UPDATES -----------------------------
            if ($record->side == "AWAY") {
                $box['all_foes']['away'] = $this->updateRecord($box['all_foes']['away'], $record->SU);
                
                if ($record->same_conference == 1 && $record->Line == 'F') {
                    $box['division_data']['a_favs'] = $this->updateRecord($box['division_data']['a_favs'], $record->SU);
                } elseif ($record->same_conference == 1 && $record->Line == 'D') {
                    $box['division_data']['a_dogs'] = $this->updateRecord($box['division_data']['a_dogs'], $record->SU);
                }

            } else { // HOME
                $box['all_foes']['home'] = $this->updateRecord($box['all_foes']['home'], $record->SU);

                if ($record->same_conference == 1 && $record->Line == 'F') {
                    $box['division_data']['h_favs'] = $this->updateRecord($box['division_data']['h_favs'], $record->SU);
                } elseif ($record->same_conference == 1 && $record->Line == 'D') {
                    $box['division_data']['h_dogs'] = $this->updateRecord($box['division_data']['h_dogs'], $record->SU);
                }
            }

            // SAVE -----------------------------------------------
            if ($SU !== "" && $record->last_event_id != $record->event_id) {
                DB::table('nfl4s_test')
                    ->where('team_id', $record->team1)
                    ->where('game', 'today')
                    ->update([
                        'BoxesData'      => json_encode($box),
                        'last_event_id'  => $record->event_id,
                        'updated_at'     => now(),
                    ]);
            }
        }

        return Command::SUCCESS;
    }

    // Move updateRecord here or import from a trait
    private function updateRecord($value, $result)
    {
        list($win, $loss) = $value ? explode('-', $value) : [0, 0];

        if ($result === 'W') {
            $win++;
        } else {
            $loss++;
        }

        return "$win-$loss";
    }
}
