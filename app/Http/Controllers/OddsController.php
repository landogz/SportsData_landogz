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

    /**
     * Function Display Odds Details 
     *
    */
    public function displayOddsDetails($league_id = null, $sport_id = null, $sportsbook_id = null, $default = true){

        $group_odds = array();
        $count = 0;
        $odd_arr = array();
        $odds = $this->getCompleteOddsDetails($league_id = $league_id, $sport_id = $sport_id, $sportsbook_id = $sportsbook_id, $default);

        // Loop Odds details
        foreach( $odds as $odd):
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
    public function getCompleteOddsDetails($league_id = null, $sport_id = null, $sportsbook_id = null, $default = true)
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
                        ->leftJoin('sports_book', 'sports_book.sportsbook_id', 'odds.sportsbook')
                        ->join('leagues', 'leagues.league_id', 'odds.league_id');

        if(!is_null($league_id)):
            $odds->where('odds.league_id', $league_id);
        endif;
        if(!is_null($sport_id) && $sport_id != 0):
            $odds->where('odds.sport_id', $sport_id);
        endif;
        if(!is_null($sportsbook_id)):
            $odds->where('odds.sportsbook', $sportsbook_id);
        endif;

        if($default):
            $odds->where('leagues.default', 1);
        endif;
        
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
    public function getOddsData(Request $request){
        $sport_id = $request->sport_id ?? null;
        
        $odds = $this->displayOddsDetails(null, (int)$sport_id, null, $request->default);
        // dd($request->default);
        // dd($odds[0]);
        return view('pages.odds.details', 
            [
                'odds' => $odds
            ]
        );
    }
}

