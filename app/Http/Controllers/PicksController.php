<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Libraries\RequestResponse;
use Illuminate\Support\Arr;
use App\Models\Leagues;

class PicksController extends Controller
{
    public function __construct(protected RequestResponse $requestResponse)
    {
        $this->requestResponse = $requestResponse;
    }

    public function index()
    {
        $leagues = Leagues::get();
        $group_picks = array();
        foreach($this->getPicksDetails()->data as $pick):
            $group_picks[$pick->league_id]['league_name'] = $pick->league_name;
            $group_picks[$pick->league_id]['league_abbreviation'] = $pick->league_abbreviation;
            $group_picks[$pick->league_id]['sport_id'] = $pick->sport;
            $group_picks[$pick->league_id]['sport_name'] = $pick->sport_name;
            $league_id = $pick->league_id;
            $filter_league = Arr::first($leagues, function ($league) use ($league_id) {
                return $league['league_id'] === $league_id;
            });
            $group_picks[$pick->league_id]['league_logo'] = $filter_league['logo_one'];
            $group_picks[$pick->league_id]['details'][$pick->pick_id] = $pick;
            $group_picks[$pick->league_id]['details'][$pick->pick_id]->discountedPrepaidPrice = format_money(floor(0.8 * (float)$pick->price));
            $group_picks[$pick->league_id]['details'][$pick->pick_id]->price = format_money($pick->price);
        endforeach;
        // dd($group_picks);
        return view('pages.picks.index', ['picks' => $group_picks, 'leagues' => $leagues]);
    }

    public function getPicksDetails()
    {
        $get_token_details = $this->requestResponse->get_access_token();
        $headers    = array('headers' => array(
                            'Accept'     => 'application/json',
                            'Authorization' => $get_token_details->token_type.' '.$get_token_details->access_token
                        )
                    );
        $picks_details = $this->requestResponse->get_request($get_token_details->host.env('GET_SD_PICKS'), $headers);
        if(gettype($picks_details) === "boolean"):
            return json_encode(array());
        endif;
        return json_decode($picks_details->getBody());
    }

    public function picksCart() {
        return view('pages.picks.cart');
    }

}
