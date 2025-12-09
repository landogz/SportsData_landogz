<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Libraries\RequestResponse;
use App\Models\Odds;
use App\Models\OpenOdds;
use App\Models\Scores;
use App\Models\LastHour;

class StoreOddsDetails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'oddsscores:store';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch latest odds and scores details and store it in internal database';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(RequestResponse $requestResponse)
    {
        $this->requestResponse = $requestResponse;
        $this->sports_list = config('staticdata.sports_list');
        $this->last_hour_details = array();
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->storeUpdatedOddsData();
    }

    /**
     * Function Store Updated Odds Data
    */
    public function storeUpdatedOddsData()
    {
        $this->info("Generating latest odds and scores details...");
    
        $current_odds_data = [];
        $open_odds_data = [];
        foreach ($this->sports_list as $key => $sport) {
            // Fetch current odds
            $odds = $this->getCurrentSportsLinesAllBooks($key);
            if (isset($odds->data)) {
                array_push($current_odds_data, $odds->data);
            }
    
            // Fetch open odds
            $open_odds = $this->getOpenSportsLinesAllBooks($key);
            if (isset($open_odds->data)) {
                array_push($open_odds_data, $open_odds->data);
            }
        }
    
        $this->info("Storing odds and scores details into database...");
        $currentTime = now();
        $currentHour = $currentTime->hour;
        $currentMinute = $currentTime->minute;
        $this->storeScoresDetails($this->getSportsScores()->data);
        // Execute tasks based on time
        if ($this->shouldRunTask($currentHour, $currentMinute)) {
            $this->storeOddsDetails($current_odds_data);
            $this->storeOpenOddsDetails($open_odds_data);
            $this->info("Storing last hour details into database...");
            $this->storeLastHourValue($this->last_hour_details);
            \Log::info("Odds and open odds stored at {$currentTime->format('H:i')}");
        }
    
        // Additional scores task for specific time range and minutes
        if ($this->isAllowedScoreTime($currentTime)) {
            $this->info("Storing scores details...");
            $this->storeScoresDetails($this->getSportsScores()->data);
            \Log::info("Scores stored at {$currentTime->format('H:i')}");
        }
    
        $this->info("Process completed successfully.");
    }
    
    /**
     * Determine if the task should run for odds and open odds.
     */
    protected function shouldRunTask($hour, $minute)
    {
        if ($hour >= 22 || $hour < 10) {
            // 10 PM through 10 AM: Every 5 minutes
            return $minute % 5 === 0;
        } elseif ($hour >= 10 && $hour < 22) {
            // 10 AM through 10 PM: Every 20 minutes
            return $minute % 20 === 0;
        }
    
        return false;
    }
    
    /**
     * Determine if the task should run for scores.
     */
    protected function isAllowedScoreTime($currentTime)
    {
        // Define the time range (9:00 AM to 3:00 AM)
        $startTime = now()->setTime(9, 0);
        $endTime = now()->addDay()->setTime(3, 0);
    
        // Define allowed minutes
        $allowedMinutes = ['08', '18', '28', '38', '48', '58'];
    
        // Check if the current time is within the allowed range and minutes
        return $currentTime->between($startTime, $endTime) &&
               in_array($currentTime->format('i'), $allowedMinutes);
    }
    
    public function getCurrentSportsLines($sport = null, $event_id = null)
    {
        $get_token_details = $this->requestResponse->get_access_token();
        $headers    = array('headers' => array(
                            'Accept'     => 'application/json',
                            'Authorization' => $get_token_details->token_type.' '.$get_token_details->access_token
                        )
                    );
        $get_current_lines = $this->requestResponse->get_request($get_token_details->host.env('GET_CURRENT_LINES').'/'.$sport, $headers);
        if(gettype($get_current_lines) === "boolean"):
            return json_encode(array());
        endif;
        return json_decode($get_current_lines->getBody());
    }

    /**
     * Function Get Current Sports Odds All Books
     * @return data array
     *
    */
    public function getCurrentSportsLinesAllBooks($sport = null, $event_id = null)
    {
        $get_token_details = $this->requestResponse->get_access_token();
        $headers    = array('headers' => array(
                            'Accept'     => 'application/json',
                            'Authorization' => $get_token_details->token_type.' '.$get_token_details->access_token
                        )
                    );
        $get_current_lines = $this->requestResponse->get_request($get_token_details->host.env('GET_CURRENT_LINES_ALL_BOOKS').'/'.$sport, $headers);
        if(gettype($get_current_lines) === "boolean"):
            return json_encode(array());
        endif;
        return json_decode($get_current_lines->getBody());
    }

    /**
     * Function Get Open Sports Odds
     * @return data array
     *
    */
    public function getOpenSportsLines($sport = null, $event_id = null)
    {
        $get_token_details = $this->requestResponse->get_access_token();
        $headers    = array('headers' => array(
                            'Accept'     => 'application/json',
                            'Authorization' => $get_token_details->token_type.' '.$get_token_details->access_token
                        )
                    );
        $get_open_lines = $this->requestResponse->get_request($get_token_details->host.env('GET_OPEN_LINES').'/'.$sport, $headers);
        if(gettype($get_open_lines) === "boolean"):
            return json_encode(array());
        endif;
        return json_decode($get_open_lines->getBody());
    }

    /**
     * Function Get Open Sports Odds All Books
     * @return data array
     *
    */
    public function getOpenSportsLinesAllBooks($sport = null, $event_id = null)
    {
        $get_token_details = $this->requestResponse->get_access_token();
        $headers    = array('headers' => array(
                            'Accept'     => 'application/json',
                            'Authorization' => $get_token_details->token_type.' '.$get_token_details->access_token
                        )
                    );
        $get_open_lines = $this->requestResponse->get_request($get_token_details->host.env('GET_OPEN_LINES_ALL_BOOKS').'/'.$sport, $headers);
        if(gettype($get_open_lines) === "boolean"):
            return json_encode(array());
        endif;
        return json_decode($get_open_lines->getBody());
    }

    /**
     * Function Get Sports Scores
     * @return data array
     *
    */
    public function getSportsScores($sport = null, $event_id = null)
    {
        $get_token_details = $this->requestResponse->get_access_token();
        $headers    = array('headers' => array(
                            'Accept'     => 'application/json',
                            'Authorization' => $get_token_details->token_type.' '.$get_token_details->access_token
                        )
                    );
        $get_sport_score = $this->requestResponse->get_request($get_token_details->host.env('GET_SPORT_SCORE'), $headers);
        
        if(gettype($get_sport_score) === "boolean"):
            return json_encode(array());
        endif;
        return json_decode($get_sport_score->getBody());
    }

    /**
     * Function Store Odds Details
     * @param $odds array 
     *
    */
    public function storeOddsDetails($odds = array())
    {
        //try
        $odds_details = array();
        
        if (count($odds) > 0) {
            // Loop for each Odds data
            foreach ($odds as $odd) {
                if (isset($odd->sports) && count($odd->sports) > 0) {
                    // Loop for each sport data
                    foreach ($odd->sports as $sport) {
                        $data = array();
                        $data['sport_id'] = $sport->sport_id ?? null;
                        $data['sport_name'] = $sport->sport_name ?? null;

                        if (isset($sport->leagues) && count($sport->leagues) > 0) {
                            // Loop for each League data
                            foreach ($sport->leagues as $league) {
                                $data['league_id'] = $league->league_id ?? null;
                                $data['league_name'] = $league->league_name ?? null;

                                if (isset($league->groups) && count($league->groups) > 0) {
                                    // Loop for each league group data
                                    foreach ($league->groups as $group) {
                                        if (isset($group->events) && count($group->events) > 0) {
                                            // Loop for each event
                                            foreach ($group->events as $event) {
                                                $data['event_date'] = $event->event_date ?? null;
                                                $data['event_id'] = $event->event_id ?? null;

                                                if (isset($event->event_participant) && count($event->event_participant) > 0) {
                                                    // Loop for each participant
                                                    foreach ($event->event_participant as $participant) {
                                                        if (count($participant) > 0) {
                                                            $last_hour = null;
                                                            // Loop team participant to get each team data
                                                            foreach ($participant as $participant_team) {
                                                                $data['rot_team'] = $participant_team->event_value->rot_team ?? null;
                                                                switch ((int)$league->league_id) {
                                                                    case 5:
                                                                    case 7:
                                                                            $data['game']   = ((int)$participant_team->event_value->game > 0) ? substr($participant_team->event_value->ov_un, 1) : $participant_team->event_value->money_line;
                                                                            $last_hour      = ((int)$participant_team->event_value->game > 0) ? $participant_team->event_value->ov_un : $participant_team->event_value->money_line;
                                                                        break;

                                                                    case 11:
                                                                            $data['game']   = ((int)$participant_team->event_value->strokes > 0) ? substr(explode(" ", $participant_team->event_value->draw)[0], 1) : $participant_team->event_value->strokes;
                                                                            $last_hour      = ((int)$participant_team->event_value->strokes > 0) ? substr(explode(" ", $participant_team->event_value->draw)[0], 1) : $participant_team->event_value->strokes;
                                                                        break;

                                                                    case 115:
                                                                        $data['game'] = $participant_team->event_value->matchup ?? null;
                                                                        $last_hour = $participant_team->event_value->matchup ?? null;
                                                                        break;

                                                                    case 105:
                                                                        $data['game'] = $participant_team->event_value->to_win ?? null;
                                                                        $last_hour = $participant_team->event_value->to_win ?? null;
                                                                        break;

                                                                    default:
                                                                        $data['game'] = $participant_team->event_value->game ?? null;
                                                                        $last_hour = ((int)$participant_team->event_value->game > 0 ) ? $participant_team->event_value->ov_un : $participant_team->event_value->game;
                                                                        break;
                                                                }

                                                                // Assign the rest of the event values
                                                                
                                                                $data['game_price'] = $participant_team->event_value->game_price ?? null;
                                                                //    if (!empty($participant_team->event_value->game_price)) {
                                                                //     $data['game_price'] = $participant_team->event_value->game_price;
                                                                //     }
                                                                $data['game_head'] = $participant_team->event_value->game_head ?? null;
                                                                $data['ov_un'] = $participant_team->event_value->ov_un ?? null;
                                                                    // if (!empty($participant_team->event_value->ov_un)) {
                                                                    // $data['ov_un'] = $participant_team->event_value->ov_un;
                                                                    // }
                                                                $data['ov_un_price'] = $participant_team->event_value->ov_un_price ?? null;

                                                                $data['ov_un_head'] = $participant_team->event_value->ov_un_head ?? null;
                                                                // if (!empty($participant_team->event_value->first_half_game)) {
                                                                //     $data['first_half_game'] = $participant_team->event_value->first_half_game;
                                                                //    }
                                                                //   if (!empty($participant_team->event_value->first_half_game_price)) {
                                                                //     $data['first_half_game_price'] = $participant_team->event_value->first_half_game_price;
                                                                //     }
                                                                $data['first_half_game'] = $participant_team->event_value->first_half_game ?? null;
                                                                $data['first_half_game_price'] = $participant_team->event_value->first_half_game_price ?? null;
                                                                $data['first_half_game_head'] = $participant_team->event_value->first_half_game_head ?? null;
                                                                //  if (!empty($participant_team->event_value->first_half_game_head)) {
                                                                //     $data['first_half_game_head'] = $participant_team->event_value->first_half_game_head;
                                                                //     }
                                                                $data['first_half_ov_un'] = $participant_team->event_value->first_half_ov_un ?? null;
                                                                //    if (!empty($participant_team->event_value->first_half_ov_un)) {
                                                                //     $data['first_half_ov_un'] = $participant_team->event_value->first_half_ov_un;
                                                                //     }
                                                                $data['first_half_ov_un_price'] = $participant_team->event_value->first_half_ov_un_price ?? null;
                                                                    // if (!empty($participant_team->event_value->first_half_ov_un_price)) {
                                                                    // $data['first_half_ov_un_price'] = $participant_team->event_value->first_half_ov_un_price;
                                                                    // }
                                                                $data['first_half_money_line'] = $participant_team->event_value->first_half_money_line ?? null;
                                                                //    if (!empty($participant_team->event_value->first_half_money_line)) {
                                                                //     $data['first_half_money_line'] = $participant_team->event_value->first_half_money_line;
                                                                //     }
                                                                $data['money_line'] = $participant_team->event_value->money_line ?? null;
                                                                //   if (!empty($participant_team->event_value->money_line)) {
                                                                //     $data['money_line'] = $participant_team->event_value->money_line;
                                                                //     }
                                                                $data['money_line_head'] = $participant_team->event_value->money_line_head ?? null;
                                                                $data['draw'] = $participant_team->event_value->draw ?? null;
                                                                $data['total'] = $participant_team->event_value->total ?? null;
                                                                $data['match'] = $participant_team->event_value->match ?? null;
                                                                $data['strokes'] = $participant_team->event_value->strokes ?? null;
                                                                $data['to_win'] = $participant_team->event_value->to_win ?? null;
                                                                $data['matchup'] = $participant_team->event_value->matchup ?? null;
                                                                $data['rounds'] = $participant_team->event_value->rounds ?? null;
                                                                $data['rounds_price'] = $participant_team->event_value->rounds_price ?? null;
                                                                $data['pitcher_full_name'] = $participant_team->event_value->pitcher_full_name ?? null;
                                                                $data['pitcher_id'] = $participant_team->event_value->pitcher_id ?? null;
                                                                $data['pitcher_hand'] = $participant_team->event_value->pitcher_hand ?? null;
                                                                $data['pitcher_name'] = $participant_team->event_value->pitcher_name ?? null;
                                                                $data['rot'] = $participant_team->event_value->rot ?? null;
                                                                $data['event_datetime_input'] = $participant_team->event_value->event_datetime_input ?? null;
                                                                $data['team_id'] = $participant_team->event_value->team_id ?? null;
                                                                $data['team_name'] = $participant_team->event_value->team_name ?? null;
                                                                $data['side'] = $participant_team->event_value->side ?? null;
                                                                $data['time_input'] = $participant_team->event_value->time_input ?? null;
                                                                $data['time_formatted'] = $participant_team->event_value->time_formatted ?? null;
                                                                $data['period'] = $participant_team->event_value->period ?? null;
                                                                $data['period_id'] = $participant_team->event_value->period_id ?? null;
                                                                $data['type'] = $participant_team->event_value->type ?? null;
                                                                $data['sportsbook'] = $participant_team->event_value->sportsbook ?? null;
                                                                $data['no_line'] = $participant_team->event_value->no_line ?? null;
                                                                $data['created_at'] = date('Y-m-d H:i:s');
                                                                
                                                                // Add the data to the odds_details array
                                                                // if (
                                                                //     is_null($data['game']) ||
                                                                //     $data['game'] === '+0' ||
                                                                //     $data['game'] === '0' ||
                                                                //     $data['game'] === 0
                                                                // ) {
                                                                //     continue;
                                                                // }
                                                                array_push($odds_details, $data);
                                                                $current_date_time = strtotime(date('Y-m-d H:i:s'));
                                                                $event_date_time = strtotime($data['event_datetime_input']);
                                                                $diff = round(($event_date_time - $current_date_time) / 3600);
                                                                if ($diff >= 1):
                                                                    array_push($this->last_hour_details, 
                                                                        array(
                                                                            'event_id'          => $data['event_id'],
                                                                            'rot'               => $data['rot'],
                                                                            'last_hour_value'   => $last_hour,
                                                                            'created_at'        => date('Y-m-d H:i:s')
                                                                            )
                                                                    );
                                                                endif;

                                                                // Upsert in batches of 1000
                                                                if (count($odds_details) == 1000) {
                                                                    Odds::upsert($odds_details, ['team_id','rot','event_id'], array_keys($data));
                                                                    $odds_details = array();
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        // Insert any remaining data
        if (count($odds_details) > 0) {
            Odds::upsert($odds_details, ['team_id', 'rot','event_id'], array_keys($data));
        }
    }

    public function storeOpenOddsDetails($odds = array())
    {
        $odds_details = array();
        if (count($odds) > 0) {
            // Loop for each Odds data
            foreach ($odds as $odd) {
                $data = array();
                if (isset($odd->sports) && count($odd->sports) > 0) {

                    // Loop for each sport data
                    foreach ($odd->sports as $sport) {
                        $data['sport_id'] = $sport->sport_id ?? null;
                        $data['sport_name'] = $sport->sport_name ?? null;
                        if (isset($sport->leagues) && count($sport->leagues) > 0) {

                            // Loop for each League data
                            foreach ($sport->leagues as $league) {
                                $data['league_id'] = $league->league_id ?? null;
                                $data['league_name'] = $league->league_name ?? null;
                                if (isset($league->groups) && count($league->groups) > 0) {

                                    // Loop for each league group data
                                    foreach ($league->groups as $group) {
                                        if (isset($group->events) && count($group->events) > 0) {

                                            // Loop for each event
                                            foreach ($group->events as $event) {
                                                $data['event_date'] = $event->event_date ?? null;
                                                $data['event_id'] = $event->event_id ?? null;
                                                if (isset($event->event_participant) && count($event->event_participant) > 0) {

                                                    // Loop for each participant
                                                    foreach ($event->event_participant as $participant) {
                                                        if (count($participant) > 0) {
                                                            // Loop team participant to get each team data
                                                            foreach ($participant as $participant_team) {
                                                                $data['rot_team'] = $participant_team->event_value->rot_team ?? null;

                                                                switch ((int)$league->league_id) {
                                                                    case 5:
                                                                    case 7:
                                                                        $data['game'] = ((int)$participant_team->event_value->game > 0) ? substr($participant_team->event_value->ov_un, 1) : $participant_team->event_value->money_line;
                                                                        break;

                                                                    case 11:
                                                                        $data['game'] = ((int)$participant_team->event_value->strokes > 0) ? substr(explode(" ", $participant_team->event_value->draw)[0], 1) : $participant_team->event_value->strokes;
                                                                        break;
                                                                    case 115:
                                                                    case 105:
                                                                        $data['game'] = $participant_team->event_value->to_win ?? null;
                                                                        break;

                                                                    default:
                                                                        $data['game'] = $participant_team->event_value->game ?? null;
                                                                        break;
                                                                }

                                                                $data['game_price'] = $participant_team->event_value->game_price ?? null;
                                                                $data['game_head'] = $participant_team->event_value->game_head ?? null;
                                                                $data['ov_un'] = $participant_team->event_value->ov_un ?? null;
                                                                $data['ov_un_price'] = $participant_team->event_value->ov_un_price ?? null;
                                                                $data['ov_un_head'] = $participant_team->event_value->ov_un_head ?? null;
                                                                $data['first_half_game'] = $participant_team->event_value->first_half_game ?? null;
                                                                $data['first_half_game_price'] = $participant_team->event_value->first_half_game_price ?? null;
                                                                $data['first_half_game_head'] = $participant_team->event_value->first_half_game_head ?? null;
                                                                $data['first_half_ov_un'] = $participant_team->event_value->first_half_ov_un ?? null;
                                                                $data['first_half_ov_un_price'] = $participant_team->event_value->first_half_ov_un_price ?? null;
                                                                $data['first_half_ov_un_head'] = $participant_team->event_value->first_half_ov_un_head ?? null;
                                                                $data['first_half_money_line'] = $participant_team->event_value->first_half_money_line ?? null;
                                                                $data['money_line'] = $participant_team->event_value->money_line ?? null;
                                                                $data['money_line_head'] = $participant_team->event_value->money_line_head ?? null;
                                                                $data['draw'] = $participant_team->event_value->draw ?? null;
                                                                $data['total'] = $participant_team->event_value->total ?? null;
                                                                $data['match'] = $participant_team->event_value->match ?? null;
                                                                $data['strokes'] = $participant_team->event_value->strokes ?? null;
                                               
                                                                $data['matchup'] = $participant_team->event_value->matchup ?? null;
                                                                $data['rounds'] = $participant_team->event_value->rounds ?? null;
                                                                $data['rounds_price'] = $participant_team->event_value->rounds_price ?? null;
                                                                $data['pitcher_full_name'] = $participant_team->event_value->pitcher_full_name ?? null;
                                                                $data['pitcher_id'] = $participant_team->event_value->pitcher_id ?? null;
                                                                $data['pitcher_hand'] = $participant_team->event_value->pitcher_hand ?? null;
                                                                $data['pitcher_name'] = $participant_team->event_value->pitcher_name ?? null;
                                                                $data['rot'] = $participant_team->event_value->rot ?? null;
                                                                $data['event_datetime_input'] = $participant_team->event_value->event_datetime_input ?? null;
                                                                $data['team_id'] = $participant_team->event_value->team_id ?? null;
                                                                $data['team_name'] = $participant_team->event_value->team_name ?? null;
                                                                $data['side'] = $participant_team->event_value->side ?? null;
                                                                $data['time_input'] = $participant_team->event_value->time_input ?? null;
                                                                $data['time_formatted'] = $participant_team->event_value->time_formatted ?? null;
                                                                $data['period'] = $participant_team->event_value->period ?? null;
                                                                $data['period_id'] = $participant_team->event_value->period_id ?? null;
                                                                $data['type'] = $participant_team->event_value->type ?? null;
                                                                $data['sportsbook'] = $participant_team->event_value->sportsbook ?? null;
                                                                $data['no_line'] = $participant_team->event_value->no_line ?? null;
                                                                $data['created_at'] = date('Y-m-d H:i:s');

                                                               
                                                               
                                                                // if (
                                                                //     is_null($data['game']) ||
                                                                //     trim((string) $data['game']) === '' ||
                                                                //     in_array((string) $data['game'], ['0', '+0'], true)
                                                                // ) {
                                                                //     continue;
                                                                // }
                                                                 // Prepare the upsert data
                                                                $odds_details[] = $data;
                                                                
                                                                // Perform upsert in batches
                                                                if (count($odds_details) == 1000) {
                                                                    OpenOdds::upsert($odds_details, ['event_id', 'rot', 'team_id'], array_keys($data));
                                                                    $odds_details = array();
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // Final batch upsert
            if (count($odds_details) > 0) {
                OpenOdds::upsert($odds_details, ['event_id','rot', 'team_id'], array_keys($data));
            }
        }

        /**
         * Function Store Scores Details
         * @param $scores array 
         *
        */
    }

    public function storeScoresDetails($scores = array())
    {
        $scores_details = array();
        
        if(count($scores) > 0):
            foreach($scores as $score_data):
                // Skip if both scores are null
                // if (is_null($score_data->home_score) && is_null($score_data->away_score)) {
                //     continue;
                // }
    
                $data = array();
                $data['event_id'] = $score_data->id ?? null;
                $data['league_id'] = $score_data->league_id ?? null;
                $data['away_rot'] = $score_data->away_rot ?? null;
                $data['home_rot'] = $score_data->home_rot ?? null;
                $data['away_score'] = $score_data->away_score ?? null;
                $data['home_score'] = $score_data->home_score ?? null;
                $data['away_score_ext'] = $score_data->away_score_ext ?? null;
                $data['home_score_ext'] = $score_data->home_score_ext ?? null;
                $data['description'] = $score_data->description ?? null;
                $data['time'] = $score_data->time ?? null;
                $data['period'] = $score_data->period ?? null;
                $data['period_id'] = $score_data->period_id ?? null;
                $data['period_summary'] = json_encode($score_data->period_summary) ?? null;
                $data['created_at'] = date('Y-m-d H:i:s');
    
                array_push($scores_details, $data);
    
                if(count($scores_details) == 1000):
                    $this->upsertScores($scores_details);
                    $scores_details = array();
                endif;
            endforeach;
        endif;
    
        if(count($scores_details) > 0):
            $this->upsertScores($scores_details);
        endif;
    }
    

    private function upsertScores($scores_details)
    {
        // Upsert the scores based on event_id and league_id
        Scores::upsert(
            $scores_details, // Data to insert or update
            ['event_id', 'league_id'], // Unique columns to determine if an update is needed
            ['away_rot', 'home_rot', 'away_score', 'home_score', 'away_score_ext', 'home_score_ext', 'description', 'time', 'period', 'period_id', 'period_summary', 'created_at'] // Columns to update if the record exists
        );
    }

    public function storeLastHourValue($last_hour_details = array()) 
    {
        if(count($last_hour_details) > 0):
            LastHour::upsert($last_hour_details, ['event_id','rot'], ['event_id', 'rot', 'last_hour_value', 'created_at']);
        endif;
    }

}

