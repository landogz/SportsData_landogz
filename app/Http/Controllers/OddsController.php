<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Libraries\RequestResponse;

use App\Models\ApiDetails;
use App\Models\Odds;
use App\Models\OpenOdds;
use App\Models\Scores;
use App\Models\SportsBook;
use App\Models\Leagues;
use App\Models\Teams;

class OddsController extends Controller
{
    public function __construct(RequestResponse $requestResponse)
    {
        $this->requestResponse = $requestResponse;
        $this->sports_list = config('staticdata.sports_list');
    }

    public function index()
    {
        // $this->storeUpdatedOddsData();
        $odds = $this->displayOddsDetails();
        // dd($odds[0]);
        return view('pages.odds', ['odds' => $odds]);
        // $this->updateTeamsData();
    }
    
    /**
     * Function Store Updated Odds Data
    */
    public function storeUpdatedOddsData()
    {
        $current_odds_data = array();
        $open_odds_data = array();
        // $scores_data = array();
        foreach($this->sports_list as $key => $sport):
            $odds = $this->getCurrentSportsLinesAllBooks($key);
            if(isset($odds->data)):
                array_push($current_odds_data, $odds->data);
            endif;
            
            $open_odds = $this->getOpenSportsLinesAllBooks($key);
            if(isset($open_odds->data)):
                array_push($open_odds_data, $open_odds->data);
            endif;

            // $scores = $this->getSportsScores($key);
            // if(isset($scores->data)):
            //     array_push($scores_data, $scores->data);
            // endif;
        endforeach;
        $this->storeOddsDetails($current_odds_data);
        $this->storeOpenOddsDetails($open_odds_data);
        $this->storeScoresDetails($this->getSportsScores()->data);
    }

    /**
     * Function Get Current Sports Odds
     * @return data array
     *
    */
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

        Odds::truncate();
        $odds_details = array();
        if(count($odds) > 0):
            // Loop for each Odds data
            foreach($odds as $odd):
                $data = array();
                if(isset($odd->sports) && count($odd->sports) > 0):

                    // Loop for each sport data
                    foreach($odd->sports as $sport):
                        $data['sport_id'] = $sport->sport_id ?? null;
                        $data['sport_name'] = $sport->sport_name ?? null;
                        if(isset($sport->leagues) && count($sport->leagues) > 0):

                            // Loop for each League data
                            foreach($sport->leagues as $league):
                                $data['league_id'] = $league->league_id ?? null;
                                $data['league_name'] = $league->league_name ?? null;
                                if(isset($league->groups) && count($league->groups) > 0):

                                    // Loop for each league group data
                                    foreach($league->groups as $group):
                                        if(isset($group->events) && count($group->events) > 0):

                                            // Loop for each event
                                            foreach($group->events as $event):
                                                $data['event_date'] = $event->event_date ?? null;
                                                $data['event_id'] = $event->event_id ?? null;
                                                if(isset($event->event_participant) && count($event->event_participant) > 0):

                                                    // Loop for each participants
                                                    foreach($event->event_participant as $participant):
                                                        if(count($participant) > 0):
                                                            // Loop team participant to get each team data
                                                            foreach($participant as $participant_team):
                                                                $data['rot_team'] = $participant_team->event_value->rot_team ?? null;
                                                                switch ((int)$league->league_id):
                                                                    case 5:
                                                                    case 7:
                                                                        $data['game'] = ((int)$participant_team->event_value->game > 0) ? substr($participant_team->event_value->ov_un, 1) : $participant_team->event_value->money_line;
                                                                        break;

                                                                    case 11:
                                                                        $data['game'] = ((int)$participant_team->event_value->strokes > 0) ? substr(explode(" ", $participant_team->event_value->draw)[0], 1) : $participant_team->event_value->strokes;
                                                                        break;
                                                                    case 115:
                                                                        $data['game'] = $participant_team->event_value->matchup ?? null;
                                                                        break;
                                                                    case 105:
                                                                        $data['game'] = $participant_team->event_value->to_win ?? null;
                                                                        break;
                                                                    
                                                                    default:
                                                                        $data['game'] = $participant_team->event_value->game ?? null;
                                                                        break;
                                                                endswitch;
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
                                                                array_push($odds_details, $data);
                                                                if(count($odds_details) == 1000):
                                                                    Odds::insert($odds_details);
                                                                    $odds_details = array();
                                                                endif;
                                                            endforeach;
                                                        endif;
                                                    endforeach;
                                                endif;
                                            endforeach;
                                        endif;
                                    endforeach;
                                endif;
                            endforeach;
                        endif;
                    endforeach;
                endif;
            endforeach;
        endif;

        if(count($odds_details) > 0):
            Odds::insert($odds_details);
        endif;
    }

    /**
     * Function Store Odds Details
     * @param $odds array 
     *
    */
    public function storeOpenOddsDetails($odds = array())
    {

        OpenOdds::truncate();
        $odds_details = array();
        if(count($odds) > 0):
            // Loop for each Odds data
            foreach($odds as $odd):
                $data = array();
                if(isset($odd->sports) && count($odd->sports) > 0):

                    // Loop for each sport data
                    foreach($odd->sports as $sport):
                        $data['sport_id'] = $sport->sport_id ?? null;
                        $data['sport_name'] = $sport->sport_name ?? null;
                        if(isset($sport->leagues) && count($sport->leagues) > 0):

                            // Loop for each League data
                            foreach($sport->leagues as $league):
                                $data['league_id'] = $league->league_id ?? null;
                                $data['league_name'] = $league->league_name ?? null;
                                if(isset($league->groups) && count($league->groups) > 0):

                                    // Loop for each league group data
                                    foreach($league->groups as $group):
                                        if(isset($group->events) && count($group->events) > 0):

                                            // Loop for each event
                                            foreach($group->events as $event):
                                                $data['event_date'] = $event->event_date ?? null;
                                                $data['event_id'] = $event->event_id ?? null;
                                                if(isset($event->event_participant) && count($event->event_participant) > 0):

                                                    // Loop for each participants
                                                    foreach($event->event_participant as $participant):
                                                        if(count($participant) > 0):
                                                            // Loop team participant to get each team data
                                                            foreach($participant as $participant_team):
                                                                $data['rot_team'] = $participant_team->event_value->rot_team ?? null;
                                                                switch ((int)$league->league_id):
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
                                                                endswitch;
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

                                                                array_push($odds_details, $data);
                                                                if(count($odds_details) == 1000):
                                                                    OpenOdds::insert($odds_details);
                                                                    $odds_details = array();
                                                                endif;
                                                            endforeach;
                                                        endif;
                                                    endforeach;
                                                endif;
                                            endforeach;
                                        endif;
                                    endforeach;
                                endif;
                            endforeach;
                        endif;
                    endforeach;
                endif;
            endforeach;
        endif;

        if(count($odds_details) > 0):
            OpenOdds::insert($odds_details);
        endif;
    }

    /**
     * Function Store Scores Details
     * @param $scores array 
     *
    */
    public function storeScoresDetails($scores = array())
    {
        Scores::truncate();
        $scores_details = array();
        if(count($scores) > 0):
            // Loop for each scores data
            // foreach($scores as $score):
            //     if(count($score) > 0):

                    // Loop each specific score data
                    foreach($scores as $score_data):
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
                            Scores::insert($scores_details);
                            $scores_details = array();
                        endif;
                    endforeach;
            //     endif;
            // endforeach;
        endif;

        if(count($scores_details) > 0):
            Scores::insert($scores_details);
        endif;
    }

    /**
     * Function Display Odds Details 
     *
    */
    public function displayOddsDetails($league_id = null, $sport_id = null, $sportsbook_id = null){

        $group_odds = array();
        $count = 0;
        $odd_arr = array();

        // Loop Odds details
        foreach($this->getCompleteOddsDetails() as $odd):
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
     * Function Get Odds 
     * @param $league_id integer
     * @param $sport_id integer
     * @return data array
    */
    public function getCompleteOddsDetails($league_id = null, $sport_id = null, $sportsbook_id = null)
    {
        $odds = Odds::selectRaw("odds.*,
                            open_odds.game as open_game,
                            scores.away_rot,
                            scores.home_rot,
                            scores.away_score,
                            scores.home_score,
                            scores.away_score_ext,
                            scores.home_score_ext,
                            scores.description,
                            scores.time,
                            scores.period as score_period,
                            scores.period_id as score_period_id,
                            scores.period_summary,
                            sports_book.sportsbook_id,
                            sports_book.name,
                            sports_book.abbreviation_one,
                            sports_book.abbreviation_two,
                            leagues.league_abbreviation,
                            leagues.logo_one,
                            teams.logo,
                            teams.team_abbreviation")
                        // ->leftJoin('open_odds', 'open_odds.rot', 'odds.rot')
                        ->leftJoin('open_odds', function($join){
                            $join->on('open_odds.event_id', '=', 'odds.event_id');
                            $join->on('open_odds.rot', '=', 'odds.rot');
                        })
                        ->leftJoin('scores', function($join){
                            $join->on('scores.event_id', '=', 'odds.event_id')
                                ->where('scores.away_rot', '=', 'odds.rot')
                                ->orWhere('scores.home_rot', '=', 'odds.rot');
                        })
                        // ->leftJoin('scores', 'scores.event_id', 'odds.event_id')
                        ->leftJoin('teams', 'teams.team_id', 'odds.team_id')
                        ->leftJoin('sports_book', 'sports_book.sportsbook_id', 'odds.sportsbook');
        if(!is_null($league_id)):
            $odds->where('league_id', $league_id);
        endif;
        if(!is_null($sport_id)):
            $odds->where('sport_id', $sport_id);
        endif;
        if(!is_null($sportsbook_id)):
            $odds->where('sportsbook', $sportsbook_id);
        endif;
        $odds->join('leagues', 'leagues.league_id', 'odds.league_id');
        $odds->where('leagues.active', 1);
        $odds->groupBy('odds.id');
        // $odds->whereIn('odds.id', [921, 922]);
        $odds->orderBy('odds.league_id', 'asc');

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
    public function getLeagues($league_id = null, $sport_id = null){
        $leagues = new Leagues;
        if(!is_null($league_id)):
            $leagues->where('league_id', $league_id);
        endif;
        if(!is_null($sport_id)):
            $leagues->where('sport_id', $sport_id);
        endif;

        return $leagues->get();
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
}

