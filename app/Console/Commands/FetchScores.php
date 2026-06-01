<?php

namespace App\Console\Commands;
use App\Libraries\RequestResponse;
use Illuminate\Console\Command;
use App\Models\Scores;

class FetchScores extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:scores';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch scores every 8 minutes';

    protected $requestResponse;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(RequestResponse $requestResponse)
    {
        $this->requestResponse = $requestResponse;
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->storeScoresDetails($this->getSportsScores()->data);
        return 0;
    }
    public function getSportsScores($sport = null, $event_id = null)
    {
        $get_token_details = $this->requestResponse->get_access_token();
        $headers    = array('headers' => array(
                            'Accept'     => 'application/json',
                            'Authorization' => $get_token_details->token_type.' '.$get_token_details->access_token
                        )
                    );
        $get_sport_score = $this->requestResponse->get_request($get_token_details->host.config('odds_api.sport_scores'), $headers);
        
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
    public function storeScoresDetails($scores = array())
    {
        $scores_details = array();
        
        if(count($scores) > 0):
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
}
