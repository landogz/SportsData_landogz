<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ApiDetails;
use App\Models\Odds;
use App\Models\OpenOdds;
use App\Models\Scores;
use App\Models\SportsBook;
use App\Models\Leagues;
use App\Models\Teams;
use App\Models\Sports;
use Illuminate\Support\Facades\DB;


use Carbon\Carbon;
use App\Services\CfbHelmet\CfbHelmetService;
use App\Services\NflHelmet\NflHelmetService;
use App\Services\WnbaTeamService;
use App\Services\Insidescore\InmateExchangeEspn\InmateExchangeEspnRowBuilder;

class OddsController extends Controller
{
    public function __construct()
    {
        $this->sports_list = config('staticdata.sports_list');
    }

    public function index()
    {
        return view('pages.odds',
            [
                'sports' => $this->getSports(),
                'default_sport' => $this->getDefaultLeague()
            ]
        );
    }

    public function index_finals()
    {
        return view('pages.final_score',
            [
                'sports' => $this->getSports(),
                'default_sport' => $this->getDefaultLeague()
            ]
        );
    }

    /**
     * Function Display Odds Details
     *
    */
    public function displayOddsDetails($league_id = null, $sport_id = null, $sportsbook_id = null, $default = true, bool $uniqueByEventRot = false, ?string $espnDate = null){

        $group_odds = array();
        $count = 0;
        $odd_arr = array();
        $odds = $this->getCompleteOddsDetails($league_id, $sport_id, $sportsbook_id, $default, $uniqueByEventRot, $espnDate);
        $wnbaTeamService = app(WnbaTeamService::class);
        $cfbHelmetService = app(CfbHelmetService::class);
        $nflHelmetService = app(NflHelmetService::class);

        // Loop Odds details
        foreach( $odds as $odd):
            // WNBA: prefer the team's own logo (managed via Edit Teams). Only fall
            // back to the configured override when the team has no logo in the DB
            // (e.g. new franchises like Toronto that aren't in the teams table yet).
            if ((int) $odd->league_id === 8 && empty($odd->logo)) {
                $wnbaLogo = $wnbaTeamService->logoPathForTeamName($odd->team_name ?? '');
                if ($wnbaLogo !== null) {
                    $odd['logo'] = $wnbaLogo;
                }
            }
            // NFL (league_id 1): show helmets from img/helmets when mapped.
            if ((int) $odd->league_id === 1) {
                $helmet = $nflHelmetService->pathForOddsTeam(
                    isset($odd->team_id) ? (int) $odd->team_id : null,
                    $odd->team_name ?? null,
                    $odd->team_abbreviation ?? null
                );
                if ($helmet !== null) {
                    $odd['logo'] = $helmet;
                }
            }
            // NCAAF/CFB (league_id 2): show helmets from CFB_Helmets when mapped.
            if ((int) $odd->league_id === 2) {
                $helmet = $cfbHelmetService->pathForOddsTeam(
                    isset($odd->team_id) ? (int) $odd->team_id : null,
                    $odd->team_name ?? null,
                    $odd->team_abbreviation ?? null
                );
                if ($helmet !== null) {
                    $odd['logo'] = $helmet;
                }
            }
            // Added event date formatted for display
            $event_date_formatted           = new Carbon($odd->event_datetime_input);
            // MLB feed can carry a stale event_datetime_input while the human-readable
            // event_date label holds the real game day. Prefer the label for MLB so
            // every view (combined "Today", details_old, finals) buckets the date correctly.
            if ((int) $odd->league_id === 5) {
                $mlbLabelDate = $this->parseOddsEventDateLabel($odd->event_date ?? null);
                if ($mlbLabelDate) {
                    $event_date_formatted = $mlbLabelDate->copy();
                }
            }
            $odd['event_date_formatted']    = $event_date_formatted->format('l m/j');
            $odd['event_date_formatted_mobile']    = $event_date_formatted->format('m/j');
            $odd['event_date_formatted_finals'] = $event_date_formatted->format('m.d.y');
            $odd['final_score']             = 'N/A';
            $odd['half_time_score']         = 'N/A';
            $odd['ht_period']               = 'N/A';
            $odd['current_time']            = 'N/A';
            $odd['period_score']            = 'N/A';
            $odd['current_period']          = 'N/A';
            $odd['current_score']           = 'N/A';
            $odd['ats']                     = 'N/A';
            $odd['game_result']             = 'N/A';
            $odd['ovun_result']             = 'N/A';
            $odd['ot']                      = false;
            $odd['nhlpuckline']             = 'N/A';
            $odd['nhlpuckline2']             = 'N/A';
            $odd['period_now']               = 'N/A';
            $odd['isHt']                  = 'N/A';
            $odd['open_view'] = '';
            $odd['period'] = '';
            $odd['previous_score'] = '';
            $odd['previous_period'] = '';
            if ($odd->game > 0) {
                $odd['open_view'] = $odd->open_ov_un;
            } else {
                if ($odd->open_game === '+0' || $odd->open_game === '-0') {
                    $odd['open_view']  = 'pk';
                } else {
                    $odd['open_view']  = $odd->open_game;
                }
            }
            $odd['lasthour_view'] = '';
            $odd['current_view'] = '';
            $odd['1h_view'] = '';
            $odd['mline_view'] = '';
            $qt1 = 0;
            $qt2 = 0;
            $top1 = 0;
            $top2 = 0;
            $top3 = 0;
            $top4 = 0;
            $top5 = 0;
            $bot1 = 0;
            $bot2 = 0;
            $bot3 = 0;
            $bot4 = 0;
            $bot5 = 0;
            $cnt_gp = 0;
            if($odd->game > 0):
                if($odd->league_id == 9):
            $odd['nhlpuckline'] =  (float)substr($odd->first_half_ov_un, 1);
            $odd['nhlpuckline2'] =  0;
                else:
                    $odd['nhlpuckline'] =  -1.5;
                    $odd['nhlpuckline2'] =  0;
                endif;
            else:
                if($odd->league_id == 9):
                $odd['nhlpuckline'] =  (float)(substr($odd->first_half_ov_un, 1)) * -1;
                $odd['nhlpuckline2'] =  (float)(substr($odd->first_half_ov_un, 1)) * -1;
                else:
                    $odd['nhlpuckline'] = -1.5;
                    $odd['nhlpuckline2'] = 1.5;
                endif;
            endif;

        //    $nhlats = (float)$odd->nhlats < 0 ? (float)$odd->nhlats : 0;
            $trimmedovun = substr($odd['ov_un'], 1);
            $ovun = (float) $trimmedovun;
            $game = $odds[0]['game'];
            $gp1 = (int)$odds[0]->game_price ?? 0;
            $gp2 = (int)$odds[1]->game_price ?? 0;
            if(abs($gp1) > abs($gp2)):
                $odds[0]['GP'] = true;
                $odds[1]['GP'] = false;
            else:
                $odds[0]['GP'] = false;
                $odds[1]['GP'] = true;
            endif;
            if (!empty($odd->period_summary)) {
                // Decode JSON data into an associative array
                $periodData = json_decode($odd->period_summary, true);

                // Check if the JSON is valid and is an array
                if (json_last_error() === JSON_ERROR_NONE && is_array($periodData)) {
                    // Initialize variables
                    $lastPeriodName = null;
                    $secondToLastPeriodName = null;
                    $hasOT = false;
                    $totalHomeScore = 0;
                    $totalAwayScore = 0;
                    $period_away_score =0;
                    $period_home_score =0;
                    $totalPeriods = count($periodData);
                    // Iterate over periods to find 'OT' and get the last period's name
                    foreach ($periodData as $index => $period) {
                        if ($index == $totalPeriods - 2) {
                            $secondToLastPeriodName = $period['name'];
                        }
                        if (isset($period['name'])) {
                            $lastPeriodName = $period['name'];
                            $totalAwayScore += (int) $period['away_score'];
                            $totalHomeScore += (int) $period['home_score'];
                            $period_away_score = (int) $period['away_score'];
                            $period_home_score = (int) $period['home_score'];
                            if (strpos($period['name'], 'OT') !== false) {
                                $hasOT = true;
                            }
                        }
                    }

                    // Assign the last period's name to 'period' key
                    switch ($odd->league_id) {
                        case 4:
                            if($lastPeriodName == '1st H')
                            {
                                $odd->period = 'HT';
                            }
                            else if($lastPeriodName == '2nd H')
                            {
                                $odd->period = 'FNL';
                            }


                            break;
                        // case 3:
                        //         if($lastPeriodName == '1st H')
                        //         {
                        //             $odd->period = 'HT';
                        //         }
                        //         else if($lastPeriodName == '2nd H')
                        //         {
                        //             $odd->period = 'FNL';
                        //         }

                        //         break;
                        default:
                            $odd->period = $lastPeriodName;
                            break;
                    }

                    $odd->previous_period = $secondToLastPeriodName;
                    if($odd->side == 'AWAY')
                    {
                        $odd->previous_score = ($totalAwayScore - $period_away_score);
                    }
                    else
                    {
                        $odd->previous_score = ($totalHomeScore - $period_home_score);
                    }


                    // Assign 1 or 0 to 'ot' key based on the presence of 'OT'
                    $odd->ot = $hasOT ? 1 : 0;
                } else {
                    // Handle invalid JSON or non-array data
                    $odd->ot = 0;
                }
            } else {
                // Handle empty or unset period_summary
                $odd->ot = 0;
            }

            // Score logic to get Half Time score, Final Score and ATS
            if(!is_null($odd->score_event_id)):
                if(count(json_decode($odd->period_summary)) > 0):
                    // Final Score
                    if((int)$odd->score_period_id == 0 && $odd->score_period == 'FINAL'):
                        if($odd->game > 0 && $odd->side =='AWAY')
                        {
                            $atsaway = 0;
                            $atshome = $odd->game;
                            $atsMLBhome = 1.5;
                            $atsMLBaway = 0;
                        }
                        else if($odd->game < 0 && $odd->side =='AWAY' )
                        {
                            // $atsaway =abs($odd->game);
                            $atsMLBhome = 0;
                            $atsMLBaway = 1.5;
                            $atsaway = abs((float) $odd->game);
                            $atshome = 0;
                        }
                        else if($odd->game > 0 && $odd->side =='HOME' )
                        {
                            $atsaway = $odd->game;
                            $atshome = 0;
                            $atsMLBhome = 0;
                            $atsMLBaway = 1.5;
                        }
                        else if($odd->game < 0 && $odd->side =='HOME' )
                        {
                            // $atshome =  abs($odd->game);
                            $atshome = abs((float) $odd->game);
                            $atsaway = 0;
                            $atsMLBhome = 1.5;
                            $atsMLBaway = 0.00;
                        }
                        else{
                            $atsaway = 0;
                            $atshome = 0;
                            $atsMLBhome = 0.00;
                            $atsMLBaway = 0.00;
                        }
                        $ats = $odd->game > 0 ? 0 : $odd->game;
                        $nhlats = $odd->game > 0 ? 0 : 1.5;
                        $away_score = (int)$odd->away_score;
                        $home_score = (int)$odd->home_score;
                        $ats_away_score = $away_score;
                        $ats_home_score = $home_score;
                        $ats_test =
                        $odd['final_score'] = ($odd->side == 'AWAY') ? $away_score : $home_score;
                        $greater_score = ($ats_away_score > $ats_home_score)? 'AWAY': (($ats_home_score > $ats_away_score) ? 'HOME' : 'DRAW');
                        if (($ats_away_score - $atsaway) > ($ats_home_score - $atshome)) {
                            $greater_score2 = 'AWAY';
                        } elseif (($ats_home_score - $atshome) > ($ats_away_score - $atsaway)) {
                            $greater_score2 = 'HOME';
                        } else {
                            $greater_score2 = 'DRAW';
                        }
                        //MLB
                        if (($ats_away_score - $atsMLBaway) > ($ats_home_score - $atsMLBhome)) {
                            $greater_scoreMLB = 'AWAY';
                        }
                        elseif (($ats_home_score - $atsMLBhome) > ($ats_away_score - $atsMLBaway)) {
                            $greater_scoreMLB = 'HOME';
                        } else {
                            $greater_scoreMLB = 'DRAW';
                        }
                        // END MLB
                        //NHL
                        if ($odd->side === 'HOME' && ($odd->game<0)) {
    // Home team gives or receives the spread
    $home_adjusted = $odd->home_score - $nhlats;
    $away_adjusted = $odd->away_score;
} else if($odd->side === 'AWAY' && ($odd->game<0)) {
    // Away team gives or receives the spread
    $away_adjusted = $odd->away_score - $nhlats;
    $home_adjusted = $odd->home_score;
}
else
{
      $away_adjusted = $odd->away_score ;
      $home_adjusted = $odd->home_score;
}

// Determine which side wins after ATS adjustment
if ($odd->away_score_nhlats > $odd->home_score_nhlats) {
    $greater_score2NHL = 'AWAY';
} elseif ($odd->away_score_nhlats < $odd->home_score_nhlats) {
    $greater_score2NHL = 'HOME';
} else {
    $greater_score2NHL = 'DRAW';
}
                        //END NHL



                        if((int)$odd->league_id == 9 ):
                            if($odd->money_line == '+0'):
                                if($odd->side == 'AWAY' && $greater_score):
                                    if($odd->side == $greater_score):
                                        $odd['game_result']= 'win';
                                        if($odd->ot == true):
                                        // Keep the team abbreviation alongside the OT marker (e.g. "Spa OT").
                                        $odd['ats'] = substr($odd->team_name, 0, 3).' OT W';
                                        else:
                                        $odd['ats'] =  substr($odd->team_name, 0, 3).' W';
                                        endif;
                                    elseif($greater_score == 'DRAW'):
                                        // Tie: show only the push/tie image (no team abbreviation).
                                        $odd['game_result']= 'push';
                                        $odd['ats'] = ($odd->ot == true) ? 'OT' : '';
                                    endif;
                                else:
                                    $total_score = ((int)$away_score + (int)$home_score);

                                    if($total_score == 0):
                                        $odd['ats'] = '';
                                    else:
                                        if ($total_score == (float)$ovun) {
                                            $odd['ats'] = 'Push ' . $ovun;
                                            $odd['ovun_result'] = 'push';
                                        } elseif ($total_score > (float)$ovun) {
                                            $odd['ats'] = 'Ovr ' . $ovun;
                                            $odd['ovun_result'] = 'over';
                                        } else {
                                            $odd['ats'] = 'Und ' . $ovun;
                                            $odd['ovun_result'] = 'under';
                                        }

                                    endif;
                                endif;
                            else:

                                // Asian-handicap cover: apply THIS row's signed handicap (money_line)
                                // to its own score, then compare to the opponent's score.
                                $row_score   = ($odd->side == 'AWAY') ? (int)$away_score : (int)$home_score;
                                $other_score = ($odd->side == 'AWAY') ? (int)$home_score : (int)$away_score;
                                $adjusted    = $row_score + (float)$odd->money_line;

                                if($adjusted > $other_score):
                                    // This team covered the spread
                                    $odd['game_result'] = 'win';
                                    $odd['ats'] = ($odd->ot == true) ? substr($odd->team_name, 0, 3).' OT W' : substr($odd->team_name, 0, 3).' W';
                                elseif($adjusted == $other_score):
                                    // Handicap push
                                    $odd['game_result'] = 'push';
                                    $odd['ats'] = ($odd->ot == true) ? substr($odd->team_name, 0, 3).' OT P' : substr($odd->team_name, 0, 3).' P';
                                else:
                                    // Did not cover -> show the game's over/under result.
                                    // This branch only runs on FINAL games, so a total of 0 is a real
                                    // 0-0 result and still grades as Under (previously it was blanked).
                                    $total_score = ((int)$away_score + (int)$home_score);

                                    if($total_score == (float)$odd->total):
                                        $odd['ats'] = 'Push '.$odd->total;
                                        $odd['ovun_result'] = 'push';
                                    elseif($total_score > (float)$odd->total):
                                        $odd['ats'] = 'Ovr '.$odd->total;
                                        $odd['ovun_result'] = 'over';
                                    else:
                                        $odd['ats'] = 'Und '.$odd->total;
                                        $odd['ovun_result'] = 'under';
                                    endif;
                                endif;

                            endif;
                            //NHL
                        elseif((int)$odd->league_id === 7):
                            $total_score = ((int)$away_score + (int)$home_score);
                            if($odd->side == $greater_score2NHL):


                                    $odd['game_result']= 'win';

                                    $odd['ats'] = substr($odd->team_name, 0, 3).' W';

                            else:


                                if($total_score == 0):
                                    $odd['ats'] = '';
                                else:
                                    if($total_score == $ovun):
                                        $odd['ats'] = 'Push '.$ovun  ;
                                        $odd['ovun_result'] = 'push';
                                    elseif($total_score > $ovun):
                                        $odd['ats'] = 'Ovr '.$ovun ;
                                        $odd['ovun_result'] = 'over';
                                    else:
                                        $odd['ats'] = 'Und '.$ovun ;
                                        $odd['ovun_result'] = 'under';
                                    endif;
                                endif;
                            endif;
                            // END NHL

                            // START MLB
                        elseif((int)$odd->league_id === 5):
                            if((int)$odd->league_id == 5 ):
                                $current = 1.5;
                            elseif((int)$odd->league_id == 9):
                                $current = $odd->game;
                            elseif((int)$odd->league_id == 10):
                                $current = $odd->matchup;
                            elseif((int)$odd->league_id == 11):
                                $current = ((int)$odd->strokes > 0) ? substr(explode(" ", $odd->draw)[0], 1) : $odd->strokes;
                            elseif((int)$odd->league_id == 14):
                                $current = $odd->to_win;
                            else:
                                $current = ((int)$odd->game > 0) ? 0 : $odd->game;
                            endif;
                            $diff_score = 0;
                            if($greater_score === 'AWAY' ):
                                $diff_score = ($away_score - $home_score);
                            else:
                                $diff_score = ($home_score - $away_score);
                            endif;

                            if($odd->side == $greater_scoreMLB || ($greater_scoreMLB == 'DRAW')):

                                if($odd->side == $greater_scoreMLB)
                                {
                                        $odd['ats'] = substr($odd->team_name, 0, 3).' W';
                                        $odd['game_result'] = 'win';
                                }
                                else{


                                        $odd['ats'] = substr($odd->team_name, 0, 3).' W' ;
                                        $odd['game_result']= 'push';
                                }

                                    else:


                                    // if($odd->ot == 1):
                                    //     $odd['final_score'] = $odd->final_score.'  OT';
                                    // endif;


                                $total_score = ((int)$away_score + (int)$home_score);

                                if($total_score == 0):
                                    $odd['ats'] = '';
                                else:
                                    if($total_score > (float)$ovun ):
                                        $odd['ats'] = 'Ovr '. (float)$ovun;
                                        $odd['ovun_result'] = 'over';
                                        elseif($total_score < (float)$ovun ):
                                        $odd['ats'] = 'Und '. (float)$ovun ;
                                        $odd['ovun_result'] = 'under';
                                        elseif($total_score == (float)$ovun ):
                                        $odd['ats'] = 'Push '. $ovun;
                                        $odd['ovun_result'] = 'push';
                                        else:
                                        $odd['ats'] =  $total_score;

                                    endif;
                                endif;



                            endif;

                        else:
                            if((int)$odd->league_id == 5 ):
                                $current = ((int)$odd->game > 0) ? substr($odd->ov_un, 1) : $odd->money_line;
                            elseif((int)$odd->league_id == 9):
                                $current = $odd->game;
                            elseif((int)$odd->league_id == 10):
                                $current = $odd->matchup;
                            elseif((int)$odd->league_id == 11):
                                $current = ((int)$odd->strokes > 0) ? substr(explode(" ", $odd->draw)[0], 1) : $odd->strokes;
                            elseif((int)$odd->league_id == 14):
                                $current = $odd->to_win;
                            else:
                                $current = ((int)$odd->game > 0) ? 0 : $odd->game;
                            endif;
                            $diff_score = 0;
                            if($greater_score === 'AWAY' ):
                                $diff_score = ($away_score - $home_score);
                            else:
                                $diff_score = ($home_score - $away_score);
                            endif;

                            if($odd->side == $greater_score2 || ($greater_score2 == 'DRAW'&& $odd->side == 'AWAY')):

                                if($odd->side == $greater_score2)
                                {
                                    if($odd->ot == 1):
                                        $odd['ats'] = 'OT ' .' W';
                                        $odd['ats'] = substr($odd->team_name, 0, 3);
                                        else:
                                        $odd['ats'] = substr($odd->team_name, 0, 3).' W';
                                        endif;
                                        $odd['game_result'] = 'win';
                                }
                                else{
                                    if($odd->ot == 1):
                                        $odd['ats'] = 'OT ';
                                        else:
                                        $odd['ats'] = substr($odd->team_name, 0, 3) ;
                                        endif;
                                    $odd['game_result']= 'push';
                                }

                                    else:


                                    // if($odd->ot == 1):
                                    //     $odd['final_score'] = $odd->final_score.'  OT';
                                    // endif;


                                $total_score = ((int)$away_score + (int)$home_score);

                                if($total_score == 0):
                                    $odd['ats'] = '';
                                else:
                                    if($total_score > (float)$ovun ):
                                        $odd['ats'] = 'Ovr '. (float)$ovun;
                                        $odd['ovun_result'] = 'over';
                                        elseif($total_score < (float)$ovun ):
                                        $odd['ats'] = 'Und '. (float)$ovun ;
                                        $odd['ovun_result'] = 'under';
                                        elseif($total_score == (float)$ovun ):
                                        $odd['ats'] = 'Push '. $ovun;
                                        $odd['ovun_result'] = 'push';
                                        else:
                                        $odd['ats'] =  $total_score;

                                    endif;
                                endif;



                            endif;
                        endif;
                        // End of Final Score
                        $this->process_halftime_score($odd);
                        $this->get_current_score($odd);
                    else:
                        // 1st Half Scrores
                        $this->process_halftime_score($odd);
                        $this->get_current_score($odd);
                    endif;
                    // End of 1st Half Scrores
                endif;

            endif;

            array_push($odd_arr, $odd);
            $count++;
            if($count == 2):
                array_push($group_odds, $odd_arr);
                $count = 0;
                $odd_arr = array();
            endif;
        endforeach;
        return $group_odds;
    }

    /**
     * Generate plain-text odds output for Inmate Exchange (league + date).
     *
     * OUTPUT FORMAT (do not change without product approval):
     * - Line 1: League abbreviation + tab + date (e.g. "CBB\t\t02.18.26")
     * - Line 2: blank
     * - Line 3: Header with first game time in col 1: "06:00PM EST    Open    Current Mline   (1st HL) 1HSc   FScore/Public%"
     * - Lines 4–5: First game’s two team rows (rot + name, then Open, Current, MLine, (1st HL), 1HSc, Public%). No time line before them.
     * - One blank line, then for each following game: time line (e.g. "06:00PM EST"), then two team rows, then one blank line.
     * - Last line: "thanks and be safe"
     * - Sort: by rot. No "N/A"; use empty string. Column widths: numName 22, open 8, current 8, line 8, f5l 8, f5sc 6, public 8.
     */
    /**
     * Parse odds.event_date label, e.g. "Thursday, June 04th, 2026".
     */
    public function parseOddsEventDateLabel(?string $eventDate): ?Carbon
    {
        if ($eventDate === null || trim($eventDate) === '') {
            return null;
        }
        $tz = 'America/New_York';
        $s = trim($eventDate);
        if (preg_match('/([A-Za-z]+)\s+(\d{1,2})(?:st|nd|rd|th)?,?\s*(\d{4})/i', $s, $m)) {
            try {
                return Carbon::parse($m[1] . ' ' . $m[2] . ' ' . $m[3], $tz)->startOfDay();
            } catch (\Exception $e) {
                // fall through
            }
        }
        try {
            return Carbon::parse($s, $tz)->startOfDay();
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Match a date picker value to an odds pair (event_date label or event_datetime_input).
     */
    public function oddsPairMatchesTargetDate(array $pair, Carbon $targetDate): bool
    {
        $row = $pair[0] ?? null;
        if (! $row) {
            return false;
        }
        $tz = 'America/New_York';
        $fromLabel = $this->parseOddsEventDateLabel($row->event_date ?? null);
        if ($fromLabel && $fromLabel->isSameDay($targetDate)) {
            return true;
        }
        $raw = $row->event_datetime_input ?? null;
        if (! $raw) {
            return false;
        }
        try {
            return Carbon::parse($raw, $tz)->isSameDay($targetDate);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Old MAIN include: event_date label or raw event_datetime_input Y-m-d (no TZ shift).
     */
    public function oddsPairMatchesInmateExchangeDate(array $pair, string $date): bool
    {
        $row = $pair[0] ?? null;
        if (! $row) {
            return false;
        }

        $fromLabel = $this->parseOddsEventDateLabel($row->event_date ?? null);
        if ($fromLabel && $fromLabel->format('Y-m-d') === $date) {
            return true;
        }

        $raw = trim((string) ($row->event_datetime_input ?? ''));
        if ($raw === '') {
            return false;
        }

        if (preg_match('/^(\d{4}-\d{2}-\d{2})/', $raw, $m)) {
            return $m[1] === $date;
        }

        try {
            return Carbon::parse($raw, 'America/New_York')->toDateString() === $date;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Calendar day for daily sports (MLB/NHL/etc.) from the odds week tab.
     */
    public function targetDateForOddsWeek(?string $week, Carbon $now): ?Carbon
    {
        return match ($week) {
            'yesterday' => $now->copy()->subDay()->startOfDay(),
            'today' => $now->copy()->startOfDay(),
            'tomorrow' => $now->copy()->addDay()->startOfDay(),
            default => null,
        };
    }

    /**
     * @param  array<int, array>  $odds
     * @return array<int, array>
     */
    public function filterOddsPairsForTargetDate(array $odds, Carbon $targetDate): array
    {
        return array_values(array_filter(
            $odds,
            fn (array $pair): bool => $this->oddsPairMatchesTargetDate($pair, $targetDate)
        ));
    }

    /**
     * Filtered odds pairs for Inmate Exchange / WNBA 4 Core sync (same rules as generateOddsText).
     *
     * @return array{0: array, 1: string} [filtered pairs, league abbrev]
     */
    public function getFilteredOddsPairsForInmateExchange(string $leagueKey, string $date, int $sportsbook_id = 158, bool $includeFinalScore = true, bool $finalsOnly = false, bool $useEspn = false): array
    {
        $espnDate = $useEspn ? $date : null;
        $leagueMap = [
            'NFL' => 'nfl', 'NBA' => 'nba', 'NCAAB' => 'cbk', 'CBB' => 'cbk',
            'NCAAFB' => 'cfb', 'CFB' => 'cfb', 'MLB' => 'mlb', 'NHL' => 'nhl',
            'CFL' => 'cfl', 'WNBA' => 'wnba', 'SOCCER' => 'soc', 'GOLF' => 'golf',
        ];
        $key = $leagueMap[strtoupper($leagueKey)] ?? strtolower($leagueKey);
        $config = $this->sports_list[$key] ?? null;
        if (! $config) {
            return [[], strtoupper($leagueKey)];
        }
        $league_id = $config['league_id'];
        $sport_id = $config['sport_id'];
        if ($key === 'cbk' && $espnDate === null) {
            $odds52 = $this->displayOddsDetails($league_id, $sport_id, 52, false, true, $espnDate);
            $odds158 = $this->displayOddsDetails($league_id, $sport_id, 158, false, true, $espnDate);
            $eventIds = [];
            $odds = [];
            foreach (array_merge($odds52, $odds158) as $pair) {
                $eid = $pair[0]->event_id ?? null;
                if ($eid !== null && in_array($eid, $eventIds, true)) {
                    continue;
                }
                $odds[] = $pair;
                if ($eid !== null) {
                    $eventIds[] = $eid;
                }
            }
        } else {
            $odds = $this->displayOddsDetails($league_id, $sport_id, $sportsbook_id, false, true, $espnDate);
        }
        $filtered = array_values(array_filter($odds, function ($pair) use ($date) {
            return $this->oddsPairMatchesInmateExchangeDate($pair, $date);
        }));
        usort($filtered, function ($a, $b) {
            return ($a[0]->rot ?? 0) <=> ($b[0]->rot ?? 0);
        });
        if ($finalsOnly) {
            // History / All export: only games that already have a final score.
            $filtered = array_values(array_filter($filtered, function ($pair) {
                foreach ($pair as $row) {
                    $fs = $row->final_score ?? null;
                    if ($fs !== null && $fs !== '' && (string) $fs !== 'N/A') {
                        return true;
                    }
                }

                return false;
            }));
        } elseif (! $includeFinalScore) {
            $filtered = array_values(array_filter($filtered, function ($pair) {
                foreach ($pair as $row) {
                    $fs = $row->final_score ?? null;
                    if ($fs !== null && $fs !== '' && (string) $fs !== 'N/A') {
                        return false;
                    }
                }

                return true;
            }));
        }
        $leagueAbbrev = ! empty($filtered)
            ? ($filtered[0][0]->league_abbreviation ?? strtoupper($leagueKey))
            : strtoupper($leagueKey);
        if ($leagueAbbrev === 'CBK') {
            $leagueAbbrev = 'CBB';
        }

        return [$filtered, $leagueAbbrev];
    }

    public function generateOddsText(string $leagueKey, string $date, int $sportsbook_id = 158, bool $includeFinalScore = true, bool $finalsOnly = false, bool $useEspn = false)
    {
        $leagueMap = [
            'NFL' => 'nfl', 'NBA' => 'nba', 'NCAAB' => 'cbk', 'CBB' => 'cbk',
            'NCAAFB' => 'cfb', 'CFB' => 'cfb', 'MLB' => 'mlb', 'NHL' => 'nhl',
            'CFL' => 'cfl', 'WNBA' => 'wnba', 'SOCCER' => 'soc', 'GOLF' => 'golf',
        ];
        $key = $leagueMap[strtoupper($leagueKey)] ?? strtolower($leagueKey);
        if (! ($this->sports_list[$key] ?? null)) {
            return "Unknown league: {$leagueKey}\n";
        }

        if ($finalsOnly) {
            $includeFinalScore = true;
        }

        [$filtered, $leagueAbbrev] = $this->getFilteredOddsPairsForInmateExchange($leagueKey, $date, $sportsbook_id, $includeFinalScore, $finalsOnly, $useEspn);
        $targetDate = Carbon::parse($date, 'America/New_York')->startOfDay();
        $dateFormatted = $targetDate->format('m.d.y');
        $formatLeague = strtoupper($leagueKey);
        if ($formatLeague === 'CBB') {
            $formatLeague = 'NCAAB';
        }

        $lines = [];
        $lines[] = $leagueAbbrev . "\t\t" . $dateFormatted;
        $lines[] = '';

        $na = function ($v) { return ($v === 'N/A' || $v === null) ? '' : (string)$v; };

        if ($formatLeague === 'NHL') {
            return $this->buildInmateExchangeOutput($filtered, $lines, $na, 'nhl', $includeFinalScore);
        }
        if ($formatLeague === 'NBA') {
            return $this->buildInmateExchangeOutput($filtered, $lines, $na, 'nba', $includeFinalScore);
        }
        if ($formatLeague === 'NCAAFB') {
            return $this->buildInmateExchangeOutput($filtered, $lines, $na, 'ncaafb', $includeFinalScore);
        }
        if ($formatLeague === 'MLB') {
            return $this->buildInmateExchangeOutput($filtered, $lines, $na, 'mlb', $includeFinalScore);
        }
        if ($formatLeague === 'SOCCER') {
            return $this->buildInmateExchangeOutput($filtered, $lines, $na, 'soccer', $includeFinalScore);
        }
        if ($formatLeague === 'WNBA') {
            return $this->buildInmateExchangeOutput($filtered, $lines, $na, 'wnba', $includeFinalScore);
        }
        if ($formatLeague === 'GOLF') {
            return $this->buildInmateExchangeOutput($filtered, $lines, $na, 'golf', $includeFinalScore);
        }
        // NCAAB, NFL, and default: NCAAB-style (header only at top, one blank line between blocks)
        return $this->buildInmateExchangeOutput($filtered, $lines, $na, 'ncaab', $includeFinalScore);
    }

    /**
     * Build league-specific plain-text output for Inmate Exchange.
     * Formats: ncaab (header only at top), ncaafb (same as ncaab), nba (header row per block), nfl (same as ncaab), nhl (Gline), mlb (header row per game: time + Pitcher/Open/…; rot + 3-letter team + pitcher name), soccer (Open, Match, OU, Draw, Goal, Public%, ATS), wnba (NCAAB-style + ATS, tighter widths), golf (Golfer, 1HRnds, 1HSc, Final).
     */
    protected function buildInmateExchangeOutput(array $filtered, array $lines, callable $na, string $format, bool $includeFinalScore = true): string
    {
        $getTime = function ($pair) {
            return $this->inmateExchangeGameTime($pair);
        };
        $stripO = function ($v) {
            return is_string($v) ? preg_replace('/^[ou]/i', '', $v) : $v;
        };
            $getRowData = function ($row) use ($na, $stripO, $format) {
            $open = $this->inmateExchangeOpenValue($row, $na, $stripO);
            $current = $na($row->game > 0 ? ($row->ov_un ?? '') : ($row->game ?? ''));
            $mline = $na($row->money_line ?? '');
            if (in_array($format, ['nba', 'wnba'], true)) {
                $firstH = $this->basketballFirstHalfLineForInmate($row, $na, $stripO);
                $f5sc = $this->basketballHalfTimeScoreForInmate($row, $na);
            } else {
                $firstH = $row->game > 0 ? (is_string($row->first_half_ov_un ?? null) ? $row->first_half_ov_un : '') : ($row->first_half_game ?? '');
                $firstH = $na($firstH);
                $firstH = $stripO($firstH);
                $f5sc = $na($row->half_time_score ?? '');
            }
            $current = $stripO($current);
            $ats = $na($row->ats ?? '');
            $teamName = $row->team_name ?? $row->team_abbreviation ?? '';
            $numName = ! empty($row->rot_blank) ? (string) $teamName : (string)$row->rot . ' ' . $teamName;
            return compact('open', 'current', 'mline', 'firstH', 'f5sc', 'ats', 'numName');
        };

        if ($format === 'nhl') {
            // Time: NY wall clock with leading zero + EST (inmate format); Gline: same as details.blade.php league 7 — puck spread + game_price.
            $getNhlTime = function ($pair) {
                return $this->inmateExchangeGameTime($pair);
            };
            $getNhlPuckSpread = function ($row) {
                return ((float) ($row->game ?? 0) > 0) ? 1.5 : -1.5;
            };
            $formatNhlGline = function ($row) use ($na, $getNhlPuckSpread) {
                $s = $getNhlPuckSpread($row);
                $spreadStr = $s > 0 ? '+1.5' : '-1.5';

                return trim($spreadStr . ' ' . $na($row->game_price ?? ''));
            };
            $hasFinalScore = false;
            if ($includeFinalScore) {
                foreach ($filtered as $pair) {
                    foreach ($pair as $row) {
                        $fs = $row->final_score ?? null;
                        if ($fs !== null && $fs !== '' && (string) $fs !== 'N/A') {
                            $hasFinalScore = true;
                            break 2;
                        }
                    }
                }
            }
            $w = ['numName' => 26, 'open' => 6, 'current' => 7, 'line' => 12, 'f5l' => 8, 'f5sc' => 5, 'public' => 7, 'ats' => 12];
            $wFscore = 7;
            $lineLabel = 'Gline';
            $firstTimeStr = !empty($filtered) ? $getNhlTime($filtered[0]) : '';
            if ($hasFinalScore) {
                $lines[] = sprintf(
                    "%-{$w['numName']}s %-{$w['open']}s %-{$w['current']}s %-{$w['line']}s %-{$w['f5l']}s %-{$w['f5sc']}s %-{$wFscore}s %-{$w['ats']}s",
                    $firstTimeStr, 'Open', 'Current', $lineLabel, '(1st HL)', '1HSc', 'FScore', 'ATS'
                );
            } else {
                $lines[] = sprintf(
                    "%-{$w['numName']}s %-{$w['open']}s %-{$w['current']}s %-{$w['line']}s %-{$w['f5l']}s %-{$w['f5sc']}s %-{$w['public']}s %-{$w['ats']}s",
                    $firstTimeStr, 'Open', 'Current', $lineLabel, '(1st HL)', '1HSc', 'Public%', ''
                );
            }
            $index = 0;
            foreach ($filtered as $pair) {
                $timeStr = $getNhlTime($pair);
                if ($index > 0) {
                    if ($hasFinalScore) {
                        $lines[] = rtrim(sprintf(
                            "%-{$w['numName']}s %-{$w['open']}s %-{$w['current']}s %-{$w['line']}s %-{$w['f5l']}s %-{$w['f5sc']}s %-{$wFscore}s %-{$w['ats']}s",
                            $timeStr, '', '', '', '', '', '', ''
                        ));
                    } else {
                        $lines[] = rtrim(sprintf(
                            "%-{$w['numName']}s %-{$w['open']}s %-{$w['current']}s %-{$w['line']}s %-{$w['f5l']}s %-{$w['f5sc']}s %-{$w['public']}s %-{$w['ats']}s",
                            $timeStr, '', '', '', '', '', '', ''
                        ));
                    }
                }
                foreach ($pair as $row) {
                    $d = $getRowData($row);
                    $rot = ! empty($row->rot_blank) ? '' : str_pad((string) ($row->rot ?? ''), 3, '0', STR_PAD_LEFT);
                    $teamName = (string) ($row->team_name ?? $row->team_abbreviation ?? '');
                    $d['numName'] = $this->inmateExchangePad(trim($rot.' '.$teamName), $w['numName']);
                    $gline = $formatNhlGline($row);
                    $atsVal = $hasFinalScore ? $this->inmateExchangeNhlAts($row, $na) : '';
                    if ($hasFinalScore) {
                        $fscore = $includeFinalScore ? $na($row->final_score ?? '') : '';
                        $lines[] = sprintf(
                            "%-{$w['numName']}s %-{$w['open']}s %-{$w['current']}s %-{$w['line']}s %-{$w['f5l']}s %-{$w['f5sc']}s %-{$wFscore}s %-{$w['ats']}s",
                            $d['numName'], $d['open'], $d['current'], $gline, $d['firstH'], $d['f5sc'], $fscore, $atsVal
                        );
                    } else {
                        $lines[] = sprintf(
                            "%-{$w['numName']}s %-{$w['open']}s %-{$w['current']}s %-{$w['line']}s %-{$w['f5l']}s %-{$w['f5sc']}s %-{$w['public']}s %-{$w['ats']}s",
                            $d['numName'], $d['open'], $d['current'], $gline, $d['firstH'], $d['f5sc'], '', $atsVal
                        );
                    }
                }
                $lines[] = '';
                $lines[] = '';
                $index++;
            }
            $lines[] = 'thanks and be safe';
            return $this->applyInmateExchangeSplitter($lines);
        }

        if ($format === 'nba') {
            $hasFinalScore = false;
            if ($includeFinalScore) {
                foreach ($filtered as $pair) {
                    foreach ($pair as $row) {
                        $fs = $row->final_score ?? null;
                        if ($fs !== null && $fs !== '' && (string)$fs !== 'N/A') {
                            $hasFinalScore = true;
                            break 2;
                        }
                    }
                }
            }
            $w = ['numName' => 25, 'open' => 7, 'current' => 7, 'line' => 7, 'f5l' => 8, 'f5sc' => 6, 'fscore' => 10, 'ats' => 12];
            $index = 0;
            foreach ($filtered as $pair) {
                $timeStr = $getTime($pair);
                if ($hasFinalScore) {
                    $header = $index === 0
                        ? [$timeStr, 'Open', 'Current', 'Mline', '(1st HL)', '1HSc', 'FScore', 'ATS']
                        : [$timeStr, '', '', '', '', '', '', ''];
                } else {
                    $header = $index === 0
                        ? [$timeStr, 'Open', 'Current', 'Mline', '(1st HL)', '1HSc', '', 'ATS']
                        : [$timeStr, '', '', '', '', '', '', ''];
                }
                $lines[] = $this->inmateExchangeColumns($header, $w);
                foreach ($pair as $row) {
                    $d = $getRowData($row);
                    $atsVal = $hasFinalScore ? $this->inmateExchangeNbaAts($row, $na) : '';
                    $fscore = $hasFinalScore ? $na($row->final_score ?? '') : '';
                    $lines[] = $this->inmateExchangeColumns(
                        [$d['numName'], $d['open'], $d['current'], $d['mline'], $d['firstH'], $d['f5sc'], $fscore, $atsVal],
                        $w
                    );
                }
                $lines[] = '';
                $lines[] = '';
                $index++;
            }
            $lines[] = 'thanks and be safe';
            return $this->applyInmateExchangeSplitter($lines);
        }

        if ($format === 'ncaafb') {
            // Same FScore/ATS switch as old MAIN ncaafb.js and NFL/NCAAB path.
            $hasFinalScore = false;
            if ($includeFinalScore) {
                foreach ($filtered as $pair) {
                    foreach ($pair as $row) {
                        $fs = $row->final_score ?? null;
                        if ($fs !== null && $fs !== '' && (string) $fs !== 'N/A') {
                            $hasFinalScore = true;
                            break 2;
                        }
                    }
                }
            }
            $w = ['numName' => 22, 'open' => 8, 'current' => 8, 'line' => 8, 'f5l' => 8, 'f5sc' => 6, 'fscore' => 10, 'ats' => 12];
            $firstTimeStr = ! empty($filtered) ? $getTime($filtered[0]) : '';
            if ($hasFinalScore) {
                $lines[] = $this->inmateExchangeColumns(
                    [$firstTimeStr, 'Open', 'Current', 'MLine', '(1st HL)', '1HSc', 'FScore', 'ATS'],
                    $w
                );
            } else {
                $lines[] = $this->inmateExchangeColumns(
                    [$firstTimeStr, 'Open', 'Current', 'MLine', '(1st HL)', '1HSc', 'Public%', ''],
                    $w
                );
            }
            $index = 0;
            foreach ($filtered as $pair) {
                $timeStr = $getTime($pair);
                if ($index > 0) {
                    $lines[] = $timeStr;
                }
                foreach ($pair as $row) {
                    $d = $getRowData($row);
                    $score = ($includeFinalScore && $hasFinalScore) ? $na($row->final_score ?? '') : '';
                    $atsVal = ($includeFinalScore && $hasFinalScore) ? $d['ats'] : '';
                    $lines[] = $this->inmateExchangeColumns(
                        [$d['numName'], $d['open'], $d['current'], $d['mline'], $d['firstH'], $d['f5sc'], $score, $atsVal],
                        $w
                    );
                }
                $lines[] = '';
                $index++;
            }
            $lines[] = 'thanks and be safe';
            return $this->applyInmateExchangeSplitter($lines);
        }

        if ($format === 'mlb') {
            $getMlbTime = function ($pair) {
                $tf = trim((string) ($pair[0]->time_formatted ?? ''));
                if ($tf !== '') {
                    $t = preg_replace('/\s+([AP]M)\b/i', '$1', $tf);
                    $t = preg_replace('/\bEDT\b/i', 'EST', $t);
                    if (! preg_match('/\bE[SD]T\b/i', $t)) {
                        $t .= ' EST';
                    }

                    return $t;
                }
                $t = trim((string) ($pair[0]->time_input ?? ''));
                $t = preg_replace('/\s+([AP]M)\b/i', '$1', $t);
                $t = preg_replace('/\bEDT\b/i', 'EST', $t);
                if ($t !== '' && ! preg_match('/\bE[SD]T\b/i', $t)) {
                    $t .= ' EST';
                }
                if ($t !== '') {
                    return $t;
                }
                $raw = $pair[0]->event_datetime_input ?? null;
                if ($raw) {
                    return Carbon::parse($raw, 'America/New_York')->format('h:iA') . ' EST';
                }

                return '';
            };
            $getMlbRotAbbr = function ($row) {
                $abbr = trim((string)($row->team_abbreviation ?? ''));
                if ($abbr === '') {
                    $lettersOnly = preg_replace('/[^A-Za-z]/', '', (string)($row->team_name ?? ''));
                    $abbr = strtoupper(substr($lettersOnly, 0, 3));
                } else {
                    $abbr = strtoupper(substr($abbr, 0, 3));
                }

                return ! empty($row->rot_blank) ? $abbr : trim((string)($row->rot ?? '')) . ' ' . $abbr;
            };
            // MLB columns align with resources/views/pages/odds/details.blade.php consensus (league_id 5):
            // Open / Current / F5-ish "1st5L" / Rline = spread (+/-1.5) then game_price (e.g. +1.5 -155).
            $getMlbRowFields = function ($row) use ($na, $stripO) {
                $gameGt0 = (float) ($row->game ?? 0) > 0;
                // Open (same as desktop-text31 @else branch for MLB)
                if ($gameGt0 && !empty($row->open_ov_un)) {
                    $open = $stripO($na($row->open_ov_un));
                } else {
                    $og = $row->open_game ?? '';
                    if ($og === '+0' || $og === '-0') {
                        $open = '0';
                    } elseif ($og === '' || $og === null) {
                        $open = '';
                    } else {
                        $open = $na($og);
                    }
                }
                // Current (text33): total uses ov_un; otherwise first-half money line (not full-game `game`)
                $current = $gameGt0
                    ? $stripO($na($row->ov_un ?? ''))
                    : $na($row->first_half_money_line ?? '');
                // 1st5L (text34): F5 total tail when game is total; else first_half_ov_un_price
                if ($gameGt0) {
                    $fhOu = $row->first_half_ov_un ?? '';
                    $first5l = is_string($fhOu) && strlen($fhOu) > 0 ? substr($fhOu, 1) : '';
                    $first5l = $stripO($na($first5l));
                } else {
                    $fhMl = $row->first_half_money_line ?? '';
                    if ($fhMl === '+0' || $fhMl === '-0') {
                        $first5l = '0';
                    } else {
                        $first5l = $na($row->first_half_ov_un_price ?? '');
                    }
                }
                // Rline: run spread then price (inverse order vs blade text35, matches product example)
                $gpRaw = $row->game_price ?? '';
                $gpStr = $na($gpRaw);
                $isFlagged = (int) ($row->is_flagged ?? 0) === 1;
                if ($isFlagged) {
                    $g = abs((float) ($row->game ?? 0));
                    $spreadStr = $g > 199 ? '+1.5' : '-1.5';
                } else {
                    $gpNum = is_numeric($gpRaw) ? (float) $gpRaw : (float) preg_replace('/[^0-9.+-]/', '', (string) $gpRaw);
                    $spreadStr = $gpNum > 0 ? '-1.5' : '+1.5';
                }
                $rline = trim($spreadStr . ' ' . $gpStr);
                $f5sc = $na($row->half_time_score ?? '');
                $ats = $na($row->ats ?? '');

                return compact('open', 'current', 'rline', 'first5l', 'f5sc', 'ats');
            };
            // Fixed widths: col1 fits game time OR "901 WAS" (same width → Open/Current/Rline align).
            // %-W.Ws truncates long strings so pitcher names cannot push odds columns.
            $w = ['timeOrRot' => 15, 'pitcher' => 20, 'open' => 6, 'current' => 7, 'line' => 12, 'f5l' => 8, 'f5sc' => 6, 'ats' => 8];
            $wFscore = 7;
            $tW = $w['timeOrRot'];
            $pW = $w['pitcher'];
            $oW = $w['open'];
            $cW = $w['current'];
            $lW = $w['line'];
            $f5lW = $w['f5l'];
            $f5sW = $w['f5sc'];
            $aW = $w['ats'];
            $mlbRow = function (
                string $c1,
                string $pitcher,
                string $open,
                string $current,
                string $line,
                string $f5l,
                string $f5sc,
                string $fscore,
                string $ats
            ) use ($tW, $pW, $oW, $cW, $lW, $f5lW, $f5sW, $wFscore, $aW) {
                return sprintf(
                    "%-{$tW}.{$tW}s %-{$pW}.{$pW}s %-{$oW}.{$oW}s %-{$cW}.{$cW}s %-{$lW}.{$lW}s %-{$f5lW}.{$f5lW}s %-{$f5sW}.{$f5sW}s %-{$wFscore}.{$wFscore}s %-{$aW}.{$aW}s",
                    $c1,
                    $pitcher,
                    $open,
                    $current,
                    $line,
                    $f5l,
                    $f5sc,
                    $fscore,
                    $ats
                );
            };
            $index = 0;
            $total = count($filtered);
            foreach ($filtered as $pair) {
                $timeStr = $getMlbTime($pair);
                $lines[] = $mlbRow(
                    $timeStr,
                    'Pitcher',
                    'Open',
                    'Current',
                    'Rline',
                    '1st5L',
                    'F5Sc',
                    'FScore',
                    'ATS'
                );
                foreach ($pair as $row) {
                    $m = $getMlbRowFields($row);
                    $rotAbbr = $getMlbRotAbbr($row);
                    $pitcher = $na($row->pitcher_full_name ?? $row->pitcher_name ?? '');
                    $fscore = '';
                    if ($includeFinalScore) {
                        $fscore = $na($row->final_score ?? '');
                    }
                    $lines[] = $mlbRow(
                        $rotAbbr,
                        $pitcher,
                        $m['open'],
                        $m['current'],
                        $m['rline'],
                        $m['first5l'],
                        $m['f5sc'],
                        $fscore,
                        $m['ats']
                    );
                }
                $lines[] = '';
                $index++;
            }
            $lines[] = 'thanks and be safe';
            return $this->applyInmateExchangeSplitter($lines);
        }

        // Soccer: Open, Match, OU, Draw, Goal, Public%, ATS; first row has empty OU/Draw, second row has ou/draw
        if ($format === 'soccer') {
            $w = ['numName' => 12, 'open' => 7, 'match' => 7, 'ou' => 6, 'draw' => 6, 'goal' => 12, 'public' => 7, 'ats' => 12];
            $firstTimeStr = !empty($filtered) ? $getTime($filtered[0]) : '';
            $lines[] = sprintf(
                "%-{$w['numName']}s %-{$w['open']}s %-{$w['match']}s %-{$w['ou']}s %-{$w['draw']}s %-{$w['goal']}s %-{$w['public']}s %-{$w['ats']}s",
                $firstTimeStr, 'Open', 'Match', 'OU', 'Draw', 'Goal', 'Public%', ''
            );
            $index = 0;
            foreach ($filtered as $pair) {
                $timeStr = $getTime($pair);
                if ($index > 0) {
                    $lines[] = $timeStr;
                }
                $rowIndex = 0;
                foreach ($pair as $row) {
                    $d = $getRowData($row);
                    $d['numName'] = strlen($d['numName']) > $w['numName'] ? substr($d['numName'], 0, $w['numName']) : $d['numName'];
                    $ou = $rowIndex === 0 ? '' : $stripO($na($row->ov_un ?? ''));
                    $draw = $rowIndex === 0 ? '' : $na($row->draw ?? '');
                    $goal = $stripO($na($row->first_half_ov_un ?? ($row->half_time_score ?? '')));
                    $public = $na($row->final_score ?? '');
                    $lines[] = sprintf(
                        "%-{$w['numName']}s %-{$w['open']}s %-{$w['match']}s %-{$w['ou']}s %-{$w['draw']}s %-{$w['goal']}s %-{$w['public']}s %-{$w['ats']}s",
                        $d['numName'], $d['open'], $d['current'], $ou, $draw, $goal, $public, $d['ats']
                    );
                    $rowIndex++;
                }
                $lines[] = '';
                $index++;
            }
            $lines[] = 'thanks and be safe';
            return $this->applyInmateExchangeSplitter($lines);
        }

        // WNBA: NCAAB-style (header only at top) with ATS; column widths [12, 4, 7, 5, 8, 4, 7, 8]
        if ($format === 'wnba') {
            $w = ['numName' => 12, 'open' => 4, 'current' => 7, 'line' => 5, 'f5l' => 8, 'f5sc' => 4, 'public' => 7, 'ats' => 8];
            $firstTimeStr = !empty($filtered) ? $getTime($filtered[0]) : '';
            $lines[] = sprintf(
                "%-{$w['numName']}s %-{$w['open']}s %-{$w['current']}s %-{$w['line']}s %-{$w['f5l']}s %-{$w['f5sc']}s %-{$w['public']}s %-{$w['ats']}s",
                $firstTimeStr, 'Open', 'Current', 'MLine', '(1st HL)', '1HSc', 'Public%', ''
            );
            $index = 0;
            foreach ($filtered as $pair) {
                $timeStr = $getTime($pair);
                if ($index > 0) {
                    $lines[] = $timeStr;
                }
                foreach ($pair as $row) {
                    $d = $getRowData($row);
                    $d['numName'] = strlen($d['numName']) > $w['numName'] ? substr($d['numName'], 0, $w['numName']) : $d['numName'];
                    $public = $na($row->final_score ?? '');
                    $lines[] = sprintf(
                        "%-{$w['numName']}s %-{$w['open']}s %-{$w['current']}s %-{$w['line']}s %-{$w['f5l']}s %-{$w['f5sc']}s %-{$w['public']}s %-{$w['ats']}s",
                        $d['numName'], $d['open'], $d['current'], $d['mline'], $d['firstH'], $d['f5sc'], $public, $d['ats']
                    );
                }
                $lines[] = '';
                $index++;
            }
            $lines[] = 'thanks and be safe';
            return $this->applyInmateExchangeSplitter($lines);
        }

        // Golf: time, Golfer (number + name), Open, Current, MLine, 1HRnds, 1HSc, Final; widths [12, 7, 7, 7, 8, 6, 10, 12]
        if ($format === 'golf') {
            $w = ['time' => 12, 'golfer' => 7, 'open' => 7, 'current' => 7, 'line' => 8, 'f5l' => 6, 'f5sc' => 10, 'public' => 12];
            $firstTimeStr = !empty($filtered) ? $getTime($filtered[0]) : '';
            $lines[] = sprintf(
                "%-{$w['time']}s %-{$w['golfer']}s %-{$w['open']}s %-{$w['current']}s %-{$w['line']}s %-{$w['f5l']}s %-{$w['f5sc']}s %-{$w['public']}s",
                $firstTimeStr, 'Golfer', 'Open', 'Current', 'MLine', '1HRnds', '1HSc', 'Final'
            );
            $index = 0;
            foreach ($filtered as $pair) {
                $timeStr = $getTime($pair);
                if ($index > 0) {
                    $lines[] = $timeStr;
                }
                foreach ($pair as $row) {
                    $d = $getRowData($row);
                    $golfer = $row->team_name ?? $row->team_abbreviation ?? '';
                    $golfer = strlen($golfer) > $w['golfer'] ? substr($golfer, 0, $w['golfer']) : $golfer;
                    $public = $na($row->final_score ?? '');
                    // First column: number (rot) for data rows to align with time column width
                    $lines[] = sprintf(
                        "%-{$w['time']}s %-{$w['golfer']}s %-{$w['open']}s %-{$w['current']}s %-{$w['line']}s %-{$w['f5l']}s %-{$w['f5sc']}s %-{$w['public']}s",
                        (string)($row->rot ?? ''), $golfer, $d['open'], $d['current'], $d['mline'], $d['firstH'], $d['f5sc'], $public
                    );
                }
                $lines[] = '';
                $index++;
            }
            $lines[] = 'thanks and be safe';
            return $this->applyInmateExchangeSplitter($lines);
        }

        // ncaab / nfl: header only at top. Always keep (1st HL) like old MAIN.
        $hasFinalScore = false;
        if ($includeFinalScore) {
            foreach ($filtered as $pair) {
                foreach ($pair as $row) {
                    $fs = $row->final_score ?? null;
                    if ($fs !== null && $fs !== '' && $fs !== 'N/A') {
                        $hasFinalScore = true;
                        break 2;
                    }
                }
            }
        }
        $w = ['numName' => 22, 'open' => 8, 'current' => 8, 'line' => 8, 'f5l' => 8, 'f5sc' => 6, 'fscore' => 10, 'ats' => 12];
        $firstTimeStr = !empty($filtered) ? $getTime($filtered[0]) : '';
        if ($hasFinalScore) {
            $lines[] = $this->inmateExchangeColumns(
                [$firstTimeStr, 'Open', 'Current', 'Mline', '(1st HL)', '1HSc', 'FScore', 'ATS'],
                $w
            );
        } else {
            $lines[] = $this->inmateExchangeColumns(
                [$firstTimeStr, 'Open', 'Current', 'Mline', '(1st HL)', '1HSc', 'Public%', ''],
                $w
            );
        }
        $index = 0;
        foreach ($filtered as $pair) {
            $timeStr = $getTime($pair);
            if ($index > 0) {
                $lines[] = $timeStr;
            }
            foreach ($pair as $row) {
                $d = $getRowData($row);
                $score = ($includeFinalScore && $hasFinalScore) ? $na($row->final_score ?? '') : '';
                $atsVal = ($includeFinalScore && $hasFinalScore) ? $d['ats'] : '';
                $lines[] = $this->inmateExchangeColumns(
                    [$d['numName'], $d['open'], $d['current'], $d['mline'], $d['firstH'], $d['f5sc'], $score, $atsVal],
                    $w
                );
            }
            $lines[] = '';
            $index++;
        }
        $lines[] = 'thanks and be safe';
        return $this->applyInmateExchangeSplitter($lines);
    }

    /**
     * Apply splitter to Inmate Exchange output: when chunk length exceeds maxChars (default 11000),
     * insert "#thanks and be safe\n\n" and start a new chunk (matches Node scripts).
     *
     * Keep in-row column spacing for alignment. Only trim end-of-line padding and
     * collapse extra blank lines between games (Corrlinks char savings without crushing columns).
     */
    protected function applyInmateExchangeSplitter(array $lines, int $maxChars = 11000): string
    {
        $result = '';
        $chunkLen = 0;
        $prevBlank = false;
        foreach ($lines as $line) {
            $line = rtrim((string) $line);
            $isBlank = $line === '';
            if ($isBlank && $prevBlank) {
                continue;
            }
            $prevBlank = $isBlank;
            $lineStr = $line."\n";
            if ($chunkLen > 0 && $chunkLen + strlen($lineStr) > $maxChars) {
                $result .= "#thanks and be safe\n\n";
                $chunkLen = 0;
                $prevBlank = false;
            }
            $result .= $lineStr;
            $chunkLen += strlen($lineStr);
        }

        return $result;
    }

    /**
     * Function Get Odds
     * @param $league_id integer
     * @param $sport_id integer
     * @return data array
    */
public function getCompleteOddsDetails($league_id = null, $sport_id = null, $sportsbook_id = null, $default = true, bool $uniqueByEventRot = false, ?string $espnDate = null)
{
    if ($espnDate !== null) {
        // Inmate Exchange "Use ESPN data": slate comes from ESPN only — the odds table is not queried.
        return app(InmateExchangeEspnRowBuilder::class)->rows((int) $league_id, $espnDate);
    }

    $odds = Odds::selectRaw("
        odds.*,
        IF(flagged.is_flagged IS NOT NULL, 1, 0) AS is_flagged,
        open_odds.game AS open_game,
        open_odds.ov_un AS open_ov_un,
        odds.first_half_game AS nhlats,
        scores.away_rot,
        scores.home_rot,
        scores.period AS game_period,
        scores.away_score,
        scores.home_score,
        scores.away_score_ext,
        scores.home_score_ext,
        scores.description,
        scores.time,
        scores.period AS score_period,
        scores.period_id AS score_period_id,
        scores.period_summary,
        scores.event_id AS score_event_id,
        sports_book.sportsbook_id,
        sports_book.name,
        sports_book.abbreviation_one,
        sports_book.abbreviation_two,
        leagues.league_abbreviation,
        leagues.logo_one,
        teams.logo,
        teams.team_abbreviation,
        last_hour.last_hour_value,

        CASE
            WHEN odds.game < 0 AND odds.side = 'AWAY' THEN (scores.away_score - 1.5)
            WHEN odds.game < 0 AND odds.side = 'HOME' THEN (scores.away_score)
            ELSE scores.away_score
        END AS away_score_nhlats,

        CASE
            WHEN odds.game < 0 AND odds.side = 'HOME' THEN (scores.home_score - 1.5)
            WHEN odds.game < 0 AND odds.side = 'AWAY' THEN (scores.home_score)
            ELSE scores.home_score
        END AS home_score_nhlats
    ")
    ->leftJoinSub(
        DB::table('odds')
            ->select('event_id', DB::raw('1 AS is_flagged'))
            ->whereRaw("game REGEXP '^-?[0-9]+(\\.[0-9]+)?$' AND ABS(CAST(game AS DECIMAL(10,2))) > 200")
            ->groupBy('event_id'),
        'flagged',
        'flagged.event_id',
        '=',
        'odds.event_id'
    )
    ->leftJoin('open_odds', function($join) {
        $join->on('open_odds.event_id', '=', 'odds.event_id');
        $join->on('open_odds.rot', '=', 'odds.rot');
    })
    ->leftJoin('last_hour', function($join) {
        $join->on('last_hour.event_id', '=', 'odds.event_id');
        $join->on('last_hour.rot', '=', 'odds.rot');
    })
    ->leftJoin('scores', 'scores.event_id', '=', 'odds.event_id')
    ->leftJoin('teams', 'teams.team_id', '=', 'odds.team_id')
    ->leftJoin('sports_book', 'sports_book.sportsbook_id', '=', 'odds.sportsbook')
    ->join('leagues', 'leagues.league_id', '=', 'odds.league_id');

    if (!is_null($league_id)) {
        $odds->where('odds.league_id', $league_id);
    }

    if (!is_null($sport_id) && $sport_id != 0) {
        $odds->where('odds.sport_id', $sport_id);
    }

    if (!is_null($sportsbook_id)) {
        $odds->where('odds.sportsbook', $sportsbook_id);
    }

    if ($default) {
        $odds->where('odds.sport_id', function ($q) {
            $q->from('leagues')
              ->selectRaw('sport_id')
              ->where('default', 1);
        });
    }

    $odds->where('leagues.active', 1);
    if ($uniqueByEventRot) {
        $odds->groupBy('odds.event_id', 'odds.rot');
    } else {
        $odds->groupBy('odds.sportsbook', 'odds.rot');
    }
    $odds->orderBy('odds.sportsbook', 'asc');
    $odds->orderBy('odds.league_id', 'asc');
    $odds->orderBy('odds.rot', 'asc');
    $odds->orderBy('odds.event_datetime_input', 'asc');

    return $odds->get();
}


    /**
     * Function Get Odds
     * @param $league_id integer
     * @param $sport_id integer
     * @return data array
    */
    public function getOdds($league_id = null, $sport_id = null){
        $odds = new Odds;
        if(!is_null($league_id)):
            $odds->where('league_id', $league_id);
        endif;
        if(!is_null($sport_id)):
            $odds->where('sport_id', $sport_id);
        endif;

        return $odds->get();
    }

    /**
     * Function Get Open Odds
     * @param $league_id integer
     * @param $sport_id integer
     * @return data array
    */
    public function getOpenOdds($league_id = null, $sport_id = null){
        $odds = new OpenOdds;
        if(!is_null($league_id)):
            $odds->where('league_id', $league_id);
        endif;
        if(!is_null($sport_id)):
            $odds->where('sport_id', $sport_id);
        endif;

        return $odds->get();
    }

    /**
     * Function Get SportsBooks
     * @param $sportsbook_id integer
     * @return data array
    */
    public function getSportsBooks($sportsbook_id = null){
        $sportsbooks = new SportsBook;

        if(!is_null($sportsbook_id)):
            $sportsbooks->where('sportsbook_id', $sportsbook_id);
        endif;

        return $sportsbooks->get();
    }

    /**
     * Function Get Scores
     * @param $league_id integer
     * @param $event_id integer
     * @param $period_id integer
     * @return data array
    */
    public function getScores($league_id = null, $event_id = null, $period_id = null){
        $scores = new Scores;
        if(!is_null($league_id)):
            $scores->where('league_id', $league_id);
        endif;
        if(!is_null($event_id)):
            $scores->where('event_id', $event_id);
        endif;
        if(!is_null($period_id)):
            $scores->where('period_id', $period_id);
        endif;

        return $scores->get();
    }

    /**
     * Function Get Leagues
     * @param $league_id integer
     * @param $sport_id integer
     * @return data array
    */
    public function getLeagues($league_id = null, $sport_id = null, $active = true){
        $leagues = new Leagues;
        if(!is_null($league_id)):
            $leagues->where('league_id', $league_id);
        endif;

        if(!is_null($sport_id)):
            $leagues->where('sport_id', $sport_id);
        endif;

        if($active):
            $leagues->where('active', 1);
        endif;

        return $leagues->get();
    }

    /**
     * Function Get Sports
     * @param $sport_id integer
     * @return data array
    */
    public function getSports($sport_id = null){
        $sports = new Sports;

        if(!is_null($sport_id)):
            $sports->where('sport_id', $sport_id);
        endif;

        return $sports->get();
    }

    /**
     * Function Get Default League
     * @return data array
    */
    public function getDefaultLeague(){
        $leagues = new Leagues;
        $leagues->where('default', 1);
        return $leagues->limit(1)->get();
    }

    /**
     * Function Update Teams Data
     **/
    public function updateTeamsData()
    {
        Teams::truncate();
        $request = $this->requestResponse->get_request('http://xml.donbest.com/v2/team/?token=H!T-u8!J5hC-I!!i');
        $teams = json_decode(json_encode(simplexml_load_string($request->getBody())), true);

        $team_data = array();
        $sport_ids = array(1,2,3,4,5);
        $league_ids = array(1,2,3,8,4,17,5,7,9);
        foreach($teams['sport'] as $sport):
            if(in_array((int)$sport['@attributes']['id'], $sport_ids)):
                $data = array();
                $data['sport_id'] = $sport['@attributes']['id'];
                if(array_key_exists('league', $sport)):
                    if(array_key_exists('@attributes', $sport['league'])):
                        if(in_array((int)$sport['league']['@attributes']['id'], $league_ids)):
                            $data['league_id'] = $sport['league']['@attributes']['id'];
                            foreach($sport['league']['team'] as $team):
                                $data['team_id'] = $team['@attributes']['id'];
                                $data['team_name'] = (!is_array($team['name'])) ? $team['name'] : null;
                                $data['team_abbreviation'] = (!is_array($team['abbreviation'])) ? $team['abbreviation'] : null;
                                $data['team_fullname'] = (!is_array($team['full_name'])) ? $team['full_name'] : null;
                                $data['team_information'] = (!is_array($team['information'])) ? $team['information'] : null;
                                array_push($team_data, $data);
                                if(count($team_data) == 1000):
                                    // Teams::truncate();
                                    Teams::insert($team_data);
                                    $team_data = array();
                                endif;
                            endforeach;
                        endif;
                    else:
                        foreach($sport['league'] as $league):
                            if(in_array((int)$league['@attributes']['id'], $league_ids)):
                                $data['league_id'] = $league['@attributes']['id'];
                                if(array_key_exists('team', $league)):
                                    foreach($league['team'] as $team):
                                        $data['team_id'] = $team['@attributes']['id'];
                                        $data['team_name'] = (!is_array($team['name'])) ? $team['name'] : null;
                                        $data['team_abbreviation'] = (!is_array($team['abbreviation'])) ? $team['abbreviation'] : null;
                                        $data['team_fullname'] = (!is_array($team['full_name'])) ? $team['full_name'] : null;
                                        $data['team_information'] = (!is_array($team['information'])) ? $team['information'] : null;
                                        array_push($team_data, $data);
                                        if(count($team_data) == 1000):
                                            // Teams::truncate();
                                            Teams::insert($team_data);
                                            $team_data = array();
                                        endif;
                                    endforeach;
                                endif;
                            endif;
                        endforeach;
                    endif;
                endif;
            endif;
        endforeach;
        if(count($team_data) > 0):
            // Teams::truncate();
            Teams::insert($team_data);
            $team_data = array();
        endif;
        dd('Done insert teams....');
    }

    /**
     * Function Get Selected Sports
     **/
    // In OddsController.php



    /**
     * A stamp the odds board polls to find out whether anything has moved.
     *
     * getOddsData costs about 160ms and returns 315KB, so re-running it on a
     * timer would spend that on every viewer regardless of whether a price
     * changed. This is one query returning a few bytes, cheap enough to check
     * often.
     *
     * Covers every table that query reads and that the feed writes. scores is
     * in there because a score changing mid-game changes the board even when
     * no price moves.
     */
    public function oddsVersion()
    {
        return response()
            ->json(['stamp' => self::oddsStamp()])
            // A cached response would defeat the whole point.
            ->header('Cache-Control', 'no-store, max-age=0');
    }

    /** Shared so the page and the endpoint cannot compute it differently. */
    public static function oddsStamp(): string
    {
        $row = \Illuminate\Support\Facades\DB::selectOne('
            SELECT GREATEST(
                COALESCE((SELECT MAX(updated_at) FROM odds), 0),
                COALESCE((SELECT MAX(updated_at) FROM scores), 0),
                COALESCE((SELECT MAX(updated_at) FROM open_odds), 0),
                COALESCE((SELECT MAX(updated_at) FROM last_hour), 0)
            ) AS stamp
        ');

        return (string) ($row->stamp ?? '');
    }

    public function getOddsData(Request $request){

        $currentDate = Carbon::now('America/New_York');


        $sport_id = $request->sport_id ?? null;
        $league = $request->league ?? null;
        $week = $request->week ?? null;

        // Default values
        $startOfWeek = null;
        $endOfWeek = null;

        // Check the selected week
        $week = $request->week ?? null;

        // Check the selected week
        // A betting "week" runs Tuesday 2:00 AM ET → the following Tuesday 2:00 AM ET,
        // so late Monday-night / early-Tuesday games still fall in the outgoing week.
        // $weekAnchor = the most recent Tuesday 2:00 AM at or before "now".
        $weekAnchor = $currentDate->copy()->startOfWeek()->addDay()->setTime(2, 0, 0); // Tuesday 2 AM of the current ISO week
        if ($currentDate->lt($weekAnchor)) {
            $weekAnchor->subWeek(); // before this Tuesday 2 AM → the week still started last Tuesday
        }

        if ($week == 'last') {
            // Last week: previous Tuesday 2 AM → this week's Tuesday 2 AM
            $startOfWeek = $weekAnchor->copy()->subWeek();
            $endOfWeek   = $weekAnchor->copy();
        }
        else if ($week == 'current') {
            // Current week: Tuesday 2 AM → next Tuesday 2 AM
            $startOfWeek = $weekAnchor->copy();
            $endOfWeek   = $weekAnchor->copy()->addWeek();
        }
        else if ($week == 'next') {
            // Next week: next Tuesday 2 AM → the Tuesday after that at 2 AM
            $startOfWeek = $weekAnchor->copy()->addWeek();
            $endOfWeek   = $weekAnchor->copy()->addWeeks(2);
        }
        else if ($week == 'yesterday') {
            // Yesterday: One day before today
            $startOfWeek = $currentDate->copy()->subDay()->startOfDay()->addHours(9); // 9:00 AM yesterday
            $endOfWeek = $currentDate->copy()->subDay()->addDay()->startOfDay()->addHours(3); // 3:00 AM today
        }
        else if ($week == 'today') {
            // Today: From 9:00 a.m. to 3:00 a.m. the next day
            $startOfWeek = $currentDate->copy()->startOfDay()->addHours(9); // 9:00 a.m. today
            $endOfWeek = $currentDate->copy()->addDay()->startOfDay()->addHours(3); // 3:00 a.m. next day
        }
        else if ($week == 'tomorrow') {
           // Tomorrow: From 9:00 AM tomorrow to 3:00 AM the day after tomorrow
            $startOfWeek = $currentDate->copy()->addDay()->startOfDay()->addHours(9); // 9:00 AM tomorrow
            $endOfWeek = $currentDate->copy()->addDays(2)->startOfDay()->addHours(3); // 3:00 AM the day after tomorrow
        }
         else {
            // If no week is specified or an invalid value is passed
            $startOfWeek = null;
            $endOfWeek = null;
        }


        // NCAAB: merge odds from sportsbooks 52 and 158 (same as inmate exchange)
        if ($sport_id === '2' && $league === 'NCAAB') {
            $odds52 = $this->displayOddsDetails(4, 2, 52, false);
            $odds158 = $this->displayOddsDetails(4, 2, 158, false);
            $eventIds = [];
            $odds = [];
            foreach (array_merge($odds52, $odds158) as $pair) {
                $eid = $pair[0]->event_id ?? null;
                if ($eid !== null && in_array($eid, $eventIds, true)) {
                    continue;
                }
                $odds[] = $pair;
                if ($eid !== null) {
                    $eventIds[] = $eid;
                }
            }
        } elseif ($sport_id === '3') {
            if (! in_array($week, ['yesterday', 'today', 'tomorrow'], true)) {
                $week = 'today';
            }
            $mlb = $this->sports_list['mlb'] ?? null;
            if ($mlb) {
                $odds = $this->displayOddsDetails($mlb['league_id'], (int) $mlb['sport_id'], 158, false);
                $targetDate = $this->targetDateForOddsWeek($week, $currentDate);
                if ($targetDate) {
                    $odds = $this->filterOddsPairsForTargetDate($odds, $targetDate);
                    $startOfWeek = $targetDate;
                }
            } else {
                $odds = $this->displayOddsDetails(null, 3, null, $request->default);
            }
        } else {
            $odds = $this->displayOddsDetails(null, (int)$sport_id, null, $request->default);
        }
        if ($sport_id === '3') {
            $targetDate = $this->targetDateForOddsWeek($week, $currentDate)
                ?? $currentDate->copy()->startOfDay();

            return view('pages.odds.details_old', [
                'odds' => $odds,
                'startOfWeek' => $targetDate,
                'preFiltered' => true,
            ]);
        }
        if ($sport_id === '0'  && $league === null) {
            // dd($currentDate);
            return view('pages.odds.details',
            [
                'odds' => $odds,
                'startOfWeek' => $startOfWeek,
                'endOfWeek' => $endOfWeek
            ]
        );
        }
        else if ($league === 'finals') {
            return view('pages.odds.finals',
            [
                'odds' => $odds, 'selected_date' => $request->selected_date
            ]
        );
        }
         else if ($league === 'finals_nhl') {
            return view('pages.odds.finals_nhl',
            [
                'odds' => $odds, 'selected_date' => $request->selected_date
            ]
        );
        }
        else if ($sport_id === '1' && $league === null) {
            return view('pages.odds.details_football',
            [
                'odds' => $odds,
                         'startOfWeek' => $startOfWeek,
                         'endOfWeek' => $endOfWeek
            ]
        );
        }
        // else if ($sport_id === '1' && $league === null) {
        //     return view('pages.odds.details_football',
        //     [
        //         'odds' => $odds,
        //         'startOfWeek' => $startOfWeek,
        //         'endOfWeek' => $endOfWeek
        //     ]
        // );
        // }
        else if ($sport_id === '1'  && $league === 'NFL') {
            return view('pages.odds.details_football_nfl',
            [
                'odds' => $odds,
                'startOfWeek' => $startOfWeek,
                'endOfWeek' => $endOfWeek
            ]
        );
        }
        else if ($sport_id === '1'  && $league === 'NCAAF') {
            return view('pages.odds.details_football_ncaaf',
            [
                'odds' => $odds,
                'startOfWeek' => $startOfWeek,
                'endOfWeek' => $endOfWeek
            ]
        );
        }
        else if ($sport_id === '2'  && $league === null) {
            return view('pages.odds.details_basketball',
            [
                'odds' => $odds,
                'startOfWeek' => $startOfWeek
            ]
        );
        }
        else if ($sport_id === '2'  && $league === 'NBA') {
            return view('pages.odds.details_basketball_nba',
            [
                'odds' => $odds,
                'startOfWeek' => $startOfWeek
            ]
        );
        }
        else if ($sport_id === '2'  && $league === 'NCAAB') {
            return view('pages.odds.details_basketball_ncaab',
            [
                'odds' => $odds,
                'startOfWeek' => $startOfWeek
            ]
        );
        }
        else if ($sport_id === '2'  && $league === 'WNBA') {
            return view('pages.odds.details_basketball_wnba',
            [
                'odds' => $odds,
                'startOfWeek' => $startOfWeek
            ]
        );
        }
        else if ($sport_id === '5') {
            // FIFA / soccer board: Game | Over/Under | Draw | Goal Line
            return view('pages.odds.details_soccer',
            [
                'odds' => $odds,
                'startOfWeek' => $startOfWeek
            ]
        );
        }
        else{
            // dd($odds);
            return view('pages.odds.details_old',
            [
                'odds' => $odds,
                'startOfWeek' => $startOfWeek
            ]
        );
        }

    }
    public function get_current_score($odd, $qt1 = 0, $qt2 = 0, $qt3 = 0, $qt4 = 0, $top1 = 0, $top2 = 0, $top3 = 0, $top4 = 0, $top5 = 0, $top6 = 0, $top7 = 0, $top8 = 0, $top9 = 0, $bot1 = 0, $bot2 = 0, $bot3 = 0, $bot4 = 0, $bot5 = 0, $bot6 = 0, $bot7 = 0, $bot8 = 0, $bot9 = 0, $gamecurrentperiod = '', $current_away_score = 0, $current_home_score = 0, $ht_period = 0, $current_time ='')
    {
        $periods = json_decode($odd->period_summary);
$latest_period_name = '';

if (!empty($periods)) {
    $last_period = end($periods);

    $latest_period_name =  substr($last_period->name, 0, 3);

}
        foreach(json_decode($odd->period_summary) as $game_period):
            if((int)$odd->league_id == 4 || (int)$odd->league_id == 17):
                if((int)$game_period->period_id == 176):
                    $gamecurrentperiod = $game_period->name;
                    if($odd->rot == $odd->away_rot):
                        $odd['current_score'] = $game_period->away_score;
                    else:
                        $odd['current_score'] = $game_period->home_score;
                    endif;
                endif;
            elseif((int)$odd->league_id == 5):

                if($odd->side == 'AWAY'):
                    switch (strtoupper($game_period->name)):
                        case 'TOP 1ST':
                                $top1 = $game_period->away_score;
                                // $gamecurrentperiod = '1ST';
                                $gamecurrentperiod = $game_period->name;
                                $current_away_score = $game_period->away_score;
                                $current_time = substr($game_period->name, 0, 3);
                                $ht_period = 0;
                            break;
                        case 'TOP 2ND':
                                $top2 = $game_period->away_score;
                                // $gamecurrentperiod = '2ND';
                                $gamecurrentperiod = $game_period->name;
                                $current_away_score = $game_period->away_score;
                                 $current_time = substr($game_period->name, 0, 3);
                                 $ht_period = 0;
                            break;
                        case 'TOP 3RD':
                                $top3 = $game_period->away_score;
                                // $gamecurrentperiod = '3RD';
                                $gamecurrentperiod = $game_period->name;
                                $current_away_score = $game_period->away_score;
                                 $current_time = substr($game_period->name, 0, 3);
                                 $ht_period = 0;
                            break;
                        case 'TOP 4TH':
                                $top4 = $game_period->away_score;
                                // $gamecurrentperiod = '4TH';
                                $gamecurrentperiod = $game_period->name;
                                $current_away_score = $game_period->away_score;
                                 $current_time = substr($game_period->name, 0, 3);
                                 $ht_period = 0;
                            break;
                        case 'TOP 5TH':
                                $top5 = $game_period->away_score;
                                // $gamecurrentperiod = '5TH';
                                $gamecurrentperiod = $game_period->name;
                                $current_away_score = $game_period->away_score;
                                 $current_time = substr($game_period->name, 0, 3);
                                 $ht_period = 0;
                            break;
                        case 'TOP 6TH':
                                $top6 = $game_period->away_score;
                                // $gamecurrentperiod = '6TH';
                                $gamecurrentperiod = $game_period->name;
                                $current_away_score = $game_period->away_score;
                                 $current_time = substr($game_period->name, 0, 3);
                                 $ht_period = 0;
                            break;
                        case 'TOP 7TH':
                                $top7 = $game_period->away_score;
                                // $gamecurrentperiod = '7TH';
                                $gamecurrentperiod = $game_period->name;
                                $current_away_score = $game_period->away_score;
                                 $current_time = substr($game_period->name, 0, 3);
                                 $ht_period = 0;
                            break;
                        case 'TOP 8TH':
                                $top8 = $game_period->away_score;
                                // $gamecurrentperiod = '8TH';
                                $gamecurrentperiod = $game_period->name;
                                $current_away_score = $game_period->away_score;
                                 $current_time = substr($game_period->name, 0, 3);
                                 $ht_period = 0;
                            break;
                        case 'TOP 9TH':
                                $top9 = $game_period->away_score;
                                // $gamecurrentperiod = '9TH';
                                $gamecurrentperiod = $game_period->name;
                                $current_away_score = $game_period->away_score;
                                 $current_time = substr($game_period->name, 0, 3);
                                 $ht_period = 0;
                            break;
                    endswitch;

                else:
                    switch (strtoupper($game_period->name)):
                        case 'BOT 1ST':
                                // $gamecurrentperiod = '1ST';
                                $gamecurrentperiod = $game_period->name;
                                $bot1 = $game_period->home_score;
                                $current_home_score = $game_period->home_score;
                                 $current_time = substr($game_period->name, 0, 3);
                            break;
                        case 'BOT 2ND':
                                // $gamecurrentperiod = '2ND';
                                $gamecurrentperiod = $game_period->name;
                                $bot2 = $game_period->home_score;
                                $current_home_score = $game_period->home_score;
                                 $current_time = substr($game_period->name, 0, 3);
                            break;
                        case 'BOT 3RD':
                                // $gamecurrentperiod = '3RD';
                                $gamecurrentperiod = $game_period->name;
                                $bot3 = $game_period->home_score;
                                $current_home_score = $game_period->home_score;
                                 $current_time = substr($game_period->name, 0, 3);
                            break;
                        case 'BOT 4TH':
                                // $gamecurrentperiod = '4TH';
                                $gamecurrentperiod = $game_period->name;
                                $bot4 = $game_period->home_score;
                                $current_home_score = $game_period->home_score;
                                 $current_time = substr($game_period->name, 0, 3);
                            break;
                        case 'BOT 5TH':
                                // $gamecurrentperiod = '5TH';
                                $gamecurrentperiod = $game_period->name;
                                $bot5 = $game_period->home_score;
                                $current_home_score = $game_period->home_score;
                                 $current_time = substr($game_period->name, 0, 3);
                                 $ht_period = 1;
                            break;
                        case 'BOT 6TH':
                                // $gamecurrentperiod = '6TH';
                                $gamecurrentperiod = $game_period->name;
                                $bot6 = $game_period->home_score;
                                $current_home_score = $game_period->home_score;
                                 $current_time = substr($game_period->name, 0, 3);
                            break;
                        case 'BOT 7TH':
                                // $gamecurrentperiod = '7TH';
                                $gamecurrentperiod = $game_period->name;
                                $bot7 = $game_period->home_score;
                                $current_home_score = $game_period->home_score;
                                 $current_time = substr($game_period->name, 0, 3);
                            break;
                        case 'BOT 8TH':
                                // $gamecurrentperiod = '8TH';
                                $gamecurrentperiod = $game_period->name;
                                $bot8 = $game_period->home_score;
                                $current_home_score = $game_period->home_score;
                                 $current_time = substr($game_period->name, 0, 3);
                            break;
                        case 'BOT 9TH':
                                // $gamecurrentperiod = '9TH';
                                $gamecurrentperiod = $game_period->name;
                                $bot9 = $game_period->home_score;
                                $current_home_score = $game_period->home_score;
                                 $current_time = substr($game_period->name, 0, 3);
                            break;
                    endswitch;
                endif;

            elseif(in_array((int)$odd->league_id, array(1, 2, 3, 8, 18))):

                if(strtoupper($game_period->name) == '1ST Q'):
                    $gamecurrentperiod = $game_period->name;
                    if($odd->side == 'AWAY'):
                        $qt1 = $game_period->away_score;
                    else:
                        $qt1 = $game_period->home_score;
                    endif;
                    $ht_period = 0;
                    $odd['isHt'] =  1;
                elseif(strtoupper($game_period->name) == '2ND Q'):
                    $gamecurrentperiod = $game_period->name;
                    if($odd->side == 'AWAY'):
                        $qt2 = $game_period->away_score;
                    else:
                        $qt2 = $game_period->home_score;
                    endif;
                    $ht_period = 1;
                    $odd['isHt'] =  1;
                elseif(strtoupper($game_period->name) == '3RD Q'):
                    $gamecurrentperiod = $game_period->name;
                    if($odd->side == 'AWAY'):
                        $qt3 = $game_period->away_score;
                    else:
                        $qt3 = $game_period->home_score;
                    endif;
                    $ht_period = 0;
                    $odd['isHt'] =  0;
                elseif(strtoupper($game_period->name) == '4TH Q'):
                    $gamecurrentperiod = $game_period->name;
                    if($odd->side == 'AWAY'):
                        $qt4 = $game_period->away_score;
                    else:
                        $qt4 = $game_period->home_score;
                    endif;
                    $ht_period = 0;
                    if (in_array($game_period->name, ['3rd Q', '4th Q']))
                {
                    $odd['isHt'] =  0;
                }
                else{
                    $odd['isHt'] =  1;
                }

                endif;

            elseif((int)$odd->league_id == 7):
                $gamecurrentperiod = $game_period->name;
                if((int)$game_period->period_id == 230):

                    if($odd->rot == $odd->away_rot):
                      $q1 = $game_period->away_score;
                        $odd['isHt'] =  1;
                    else:
                         $q1 = $game_period->home_score;
                    endif;
                    $odd['isHt'] =  1;

                 elseif((int)$game_period->period_id == 231):

                    if($odd->rot == $odd->away_rot):
                      $q2 = $game_period->away_score;
                        $odd['isHt'] =  1;
                    else:
                         $q2 = $game_period->home_score;
                    endif;
                    $odd['isHt'] =  1;

                      elseif((int)$game_period->period_id == 232):

                    if($odd->rot == $odd->away_rot):
                      $q3 = $game_period->away_score;
                        $odd['isHt'] =  1;
                    else:
                         $q3 = $game_period->home_score;
                    endif;
                    $odd['isHt'] =  1;
                endif;

            elseif(in_array((int)$odd->league_id, array(9, 10, 14))):
                $gamecurrentperiod = $game_period->name;
                if((int)$game_period->period_id == 240):
                    if($odd->rot == $odd->away_rot):
                        $odd['current_score'] = $game_period->away_score;
                        $odd['isHt'] =  1;
                    else:
                        $odd['current_score'] = $game_period->home_score;
                        $odd['isHt'] =  1;
                    endif;
                endif;

            endif;

        endforeach;

        if((int)$odd->league_id == 5):
            $odd['current_period'] = $gamecurrentperiod;
            if($odd->side == 'AWAY'):
                $odd['current_score'] = ((int)$top1 + (int)$top2 + (int)$top3 + (int)$top4 + (int)$top5 + (int)$top6 + (int)$top7 + (int)$top8 + (int)$top9);
                $odd['period_score'] = (int)$current_away_score;
                $odd['current_time'] = $current_time;
                $odd['period_now'] = $latest_period_name;
                if (in_array($game_period->name, ['TOP 6th', 'TOP 7th', 'TOP 8th', 'TOP 9th', 'TOP 10th']))
                {
                    $odd['isHt'] =  0;
                }
                else{
                    $odd['isHt'] =  1;
                }
            else:
                $odd['current_score'] = ((int)$bot1 + (int)$bot2 + (int)$bot3 + (int)$bot4 + (int)$bot5 + (int)$bot6  + (int)$bot7 + (int)$bot8 + (int)$bot9);
                $odd['period_score'] = (int)$current_home_score;
                $odd['current_time'] = $current_time;
                $odd['period_now'] = $latest_period_name;
                if (in_array($game_period->name, ['BOT 6th', 'BOT 7th', 'BOT 8th', 'BOT 9th', 'BOT 10th']))
                {
                    $odd['isHt'] =  0;
                }
                else{
                    $odd['isHt'] = 1;
                }
            endif;
        endif;

        if(in_array((int)$odd->league_id, array(1, 2, 3, 8, 18))):

            $odd['current_score'] = ($qt1 + $qt2  + $qt3  + $qt4 ) ;
            $odd['current_period'] = $gamecurrentperiod;
            if (in_array($latest_period_name, ['1st Q', '2nd Q']))
            {
                $odd['isHt'] = 1;
            }
            else{
                $odd['isHt'] = 0;
            }
        endif;
    }

    /*
     * Function Process Half Time Score
    */
    public function process_halftime_score($odd, $qt1 = 0, $qt2 = 0, $top1 = 0, $top2 = 0, $top3 = 0, $top4 = 0, $top5 = 0, $bot1 = 0, $bot2 = 0, $bot3 = 0, $bot4 = 0, $bot5 = 0){
        foreach(json_decode($odd->period_summary) as $game_period):
            if((int)$odd->league_id == 4 || (int)$odd->league_id == 17):
                if((int)$game_period->period_id == 176):
                    if($odd->rot == $odd->away_rot):
                        $odd['half_time_score'] = $game_period->away_score;
                    else:
                        $odd['half_time_score'] = $game_period->home_score;
                    endif;
                endif;
            elseif((int)$odd->league_id == 5):

                if($odd->side == 'AWAY'):
                    switch (strtoupper($game_period->name)):
                        case 'TOP 1ST':
                                $top1 = $game_period->away_score;
                            break;
                        case 'TOP 2ND':
                                $top2 = $game_period->away_score;
                            break;
                        case 'TOP 3RD':
                                $top3 = $game_period->away_score;
                            break;
                        case 'TOP 4TH':
                                $top4 = $game_period->away_score;
                            break;
                        case 'TOP 5TH':
                                $top5 = $game_period->away_score;
                            break;
                    endswitch;

                else:
                    switch (strtoupper($game_period->name)):
                        case 'BOT 1ST':
                                $bot1 = $game_period->home_score;
                            break;
                        case 'BOT 2ND':
                                $bot2 = $game_period->home_score;
                            break;
                        case 'BOT 3RD':
                                $bot3 = $game_period->home_score;
                            break;
                        case 'BOT 4TH':
                                $bot4 = $game_period->home_score;
                            break;
                        case 'BOT 5TH':
                                $bot5 = $game_period->home_score;
                            break;
                    endswitch;
                endif;

            elseif(in_array((int)$odd->league_id, array(1, 2, 3, 8, 18))):

                if(strtoupper($game_period->name) == '1ST Q'):

                    if($odd->side == 'AWAY'):
                        $qt1 = $game_period->away_score;
                    else:
                        $qt1 = $game_period->home_score;
                    endif;

                elseif(strtoupper($game_period->name) == '2ND Q'):

                    if($odd->side == 'AWAY'):
                        $qt2 = $game_period->away_score;
                    else:
                        $qt2 = $game_period->home_score;
                    endif;

                endif;
                $odd['half_time_score'] = $qt1 +$qt2  ;
            elseif((int)$odd->league_id == 7):

                if((int)$game_period->period_id == 230):
                    if($odd->rot == $odd->away_rot):
                        $odd['half_time_score'] = $game_period->away_score;
                    else:
                        $odd['half_time_score'] = $game_period->home_score;
                    endif;
                endif;

            elseif(in_array((int)$odd->league_id, array(9, 10, 14))):

                if((int)$game_period->period_id == 240):
                    if($odd->rot == $odd->away_rot):
                        $odd['half_time_score'] = $game_period->away_score;
                    else:
                        $odd['half_time_score'] = $game_period->home_score;
                    endif;
                endif;

            endif;

        endforeach;

        if((int)$odd->league_id == 5):

            if($odd->side == 'AWAY'):
                $odd['half_time_score'] = ((int)$top1 + (int)$top2 + (int)$top3 + (int)$top4 + (int)$top5);

            else:
                $odd['half_time_score'] = ((int)$bot1 + (int)$bot2 + (int)$bot3 + (int)$bot4 + (int)$bot5);

            endif;
        endif;

        if (in_array((int) $odd->league_id, [1, 2, 3, 8, 18], true)) {
            $odd['half_time_score'] = (int) $qt1 + (int) $qt2;
        }
    }

    /**
     * Old MAIN kickoff: leading-zero hour + EST (never EDT).
     */
    protected function inmateExchangeGameTime(array $pair): string
    {
        $row = $pair[0] ?? null;
        $timeInput = (string) ($row->time_input ?? '');
        if (preg_match('/(\d{1,2}):(\d{2})\s*([AP]M)/i', $timeInput, $m)) {
            return str_pad($m[1], 2, '0', STR_PAD_LEFT).':'.$m[2].strtoupper($m[3]).' EST';
        }
        $raw = $row->event_datetime_input ?? null;
        if ($raw) {
            return Carbon::parse($raw, 'America/New_York')->format('h:iA').' EST';
        }
        $t = preg_replace('/\s+([AP]M)\b/i', '$1', $timeInput) ?? $timeInput;
        $t = preg_replace('/\bEDT\b/i', 'EST', $t) ?? $t;
        if ($t !== '' && ! preg_match('/\bE[SD]T\b/i', $t)) {
            $t .= ' EST';
        }

        return preg_replace('/^(\d):/', '0$1:', $t) ?? $t;
    }

    /**
     * Open uses the opening side (open_game), not the current favorite.
     * parseInt("+1") > 0 in old MAIN, so a +1 opener prints the opening total.
     */
    protected function inmateExchangeOpenValue($row, callable $na, callable $stripO): string
    {
        $openGame = $row->open_game ?? '';
        if (is_numeric($openGame) && (float) $openGame > 0) {
            return $stripO($na($row->open_ov_un ?? ''));
        }
        if ($openGame === '+0' || $openGame === '-0') {
            return 'pk';
        }
        $openGame = trim((string) $openGame);

        return $openGame === '' ? 'pk' : $stripO($na($openGame));
    }

    /**
     * Old MAIN NHL ATS: total row (game > 0) = Ovr/Und; money-line row = puck 1.5 W/L/P.
     */
    protected function inmateExchangeNhlAts($row, callable $na): string
    {
        $away = (int) ($row->away_score ?? 0);
        $home = (int) ($row->home_score ?? 0);
        $game = (float) ($row->game ?? 0);
        if ($game > 0) {
            $total = $away + $home;
            $ou = preg_replace('/^[ou]/i', '', (string) $na($row->ov_un ?? ''));
            if ($total === 0) {
                return '';
            }
            if ($ou !== '' && $total == (float) $ou) {
                return 'Push '.$ou;
            }
            if ($ou !== '' && $total > (float) $ou) {
                return 'Ovr '.$ou;
            }
            if ($ou !== '') {
                return 'Und '.$ou;
            }

            return '';
        }

        $side = strtoupper((string) ($row->side ?? ''));
        $rowScore = $side === 'AWAY' ? $away : $home;
        $otherScore = $side === 'AWAY' ? $home : $away;
        $diff = $rowScore - 1.5;
        $abbr = substr((string) ($row->team_name ?? $row->team_abbreviation ?? ''), 0, 3);
        if ($diff > $otherScore) {
            return $abbr.' W';
        }
        if ($diff < $otherScore) {
            return $abbr.' L';
        }

        return $abbr.' P';
    }

    /**
     * Old MAIN NBA ATS: current spread (< 0) = team W/L/P; current total = Ovr/Und (equal is Und).
     */
    protected function inmateExchangeNbaAts($row, callable $na): string
    {
        $away = (int) ($row->away_score ?? 0);
        $home = (int) ($row->home_score ?? 0);
        $game = (float) ($row->game ?? 0);
        $side = strtoupper((string) ($row->side ?? ''));
        $abbr = substr((string) ($row->team_name ?? $row->team_abbreviation ?? ''), 0, 3);

        if ($game < 0) {
            $greater = $away > $home ? 'AWAY' : ($home > $away ? 'HOME' : 'DRAW');
            if ($side === $greater) {
                $diff = $greater === 'AWAY' ? ($away - $home) : ($home - $away);
                $spread = abs($game);
                if ($diff == $spread) {
                    return $abbr.' P';
                }
                if ($diff < $spread) {
                    return $abbr.' L';
                }

                return $abbr.' W';
            }

            return $abbr.' L';
        }

        $line = preg_replace('/^[ou]/i', '', (string) $na($row->ov_un ?? ''));
        if ($line === '') {
            $line = (string) $game;
        }
        $total = $away + $home;
        if ($total === 0 || $line === '') {
            return '';
        }
        if ($total > (float) $line) {
            return 'Ovr '.$line;
        }

        return 'Und '.$line;
    }

    protected function inmateExchangePad(string $value, int $width): string
    {
        $len = mb_strlen($value, 'UTF-8');
        if ($len > $width) {
            return mb_substr($value, 0, max(0, $width - 1), 'UTF-8').'…';
        }

        return $value.str_repeat(' ', max(0, $width - $len));
    }

    /**
     * @param  array<int|string, mixed>  $values
     * @param  array<int|string, int>  $widths
     */
    protected function inmateExchangeColumns(array $values, array $widths): string
    {
        $parts = [];
        $vals = array_values($values);
        $cols = array_values($widths);
        foreach ($cols as $i => $width) {
            $parts[] = $this->inmateExchangePad((string) ($vals[$i] ?? ''), (int) $width);
        }

        // Keep column gaps; only drop end-of-line padding.
        return rtrim(implode(' ', $parts));
    }

    /**
     * First-half line for basketball inmate output (matches details_basketball_* blade desktop-text34).
     */
    protected function basketballFirstHalfLineForInmate($row, callable $na, callable $stripO): string
    {
        $game = $row->game ?? 0;
        if ((float) $game > 0) {
            $fh = $row->first_half_ov_un ?? '';
            if (is_string($fh) && $fh !== '') {
                $fh = substr($fh, 1);
            }

            return $stripO($na($fh));
        }
        return $stripO($na($row->first_half_game ?? ''));
    }

    /**
     * Half-time points for basketball inmate output (1st + 2nd quarter), with period_summary fallback.
     */
    protected function basketballHalfTimeScoreForInmate($row, callable $na): string
    {
        $hts = $row->half_time_score ?? null;
        if ($hts !== null && $hts !== '' && (string) $hts !== 'N/A') {
            return $na((string) $hts);
        }
        $summary = $row->period_summary ?? null;
        if (! $summary) {
            return '';
        }
        $periods = json_decode($summary, true);
        if (! is_array($periods)) {
            return '';
        }
        $qt1 = 0;
        $qt2 = 0;
        $side = strtoupper((string) ($row->side ?? ''));
        foreach ($periods as $period) {
            $name = strtoupper((string) ($period['name'] ?? ''));
            if ($name === '1ST Q') {
                $qt1 = $side === 'AWAY'
                    ? (int) ($period['away_score'] ?? 0)
                    : (int) ($period['home_score'] ?? 0);
            } elseif ($name === '2ND Q') {
                $qt2 = $side === 'AWAY'
                    ? (int) ($period['away_score'] ?? 0)
                    : (int) ($period['home_score'] ?? 0);
            }
        }
        if ($qt1 > 0 || $qt2 > 0) {
            return (string) ($qt1 + $qt2);
        }

        return '';
    }
}
