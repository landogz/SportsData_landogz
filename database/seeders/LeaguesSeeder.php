<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Leagues;

class LeaguesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Leagues::updateOrCreate(
            [
                'league_id' => 1, 
                'sport_id' => 1
            ],
            [
                'league_id' => 1,
                'league_name' => 'NFL',
                'league_abbreviation' => 'NFL',
                'league_information' => '',
                'sport_id' => 1,
                'sport_name' => 'Football',
                'sport_abbreviation' => 'FB',
                'active' => 1,
                'default' => 0
            ]
        );
        Leagues::updateOrCreate(
            [
                'league_id' => 2, 
                'sport_id' => 1
            ],
            [
                'league_id' => 2,
                'league_name' => 'Ncaaf div I-A',
                'league_abbreviation' => 'CFB',
                'league_information' => '',
                'sport_id' => 1,
                'sport_name' => 'Football',
                'sport_abbreviation' => 'FB',
                'active' => 1,
                'default' => 0
            ]
        );
        Leagues::updateOrCreate(
            [
                'league_id' => 3, 
                'sport_id' => 2
            ],
            [
                'league_id' => 3,
                'league_name' => 'NBA',
                'league_abbreviation' => 'NBA',
                'league_information' => '',
                'sport_id' => 2,
                'sport_name' => 'Basketball',
                'sport_abbreviation' => 'BK',
                'active' => 1,
                'default' => 0
            ]
        );
        Leagues::updateOrCreate(
            [
                'league_id' => 8, 
                'sport_id' => 2
            ],
            [
                'league_id' => 8,
                'league_name' => 'WNBA',
                'league_abbreviation' => 'WNBA',
                'league_information' => '',
                'sport_id' => 2,
                'sport_name' => 'Basketball',
                'sport_abbreviation' => 'BK',
                'active' => 1,
                'default' => 0
            ]
        );
        Leagues::updateOrCreate(
            [
                'league_id' => 4, 
                'sport_id' => 2
            ],
            [
                'league_id' => 4,
                'league_name' => 'MNCAAB',
                'league_abbreviation' => 'CBK',
                'league_information' => '',
                'sport_id' => 2,
                'sport_name' => 'Basketball',
                'sport_abbreviation' => 'BK',
                'active' => 1,
                'default' => 0
            ]
        );
        Leagues::updateOrCreate(
            [
                'league_id' => 17, 
                'sport_id' => 2
            ],
            [
                'league_id' => 17,
                'league_name' => 'WNCAAB',
                'league_abbreviation' => 'WCBK',
                'league_information' => '',
                'sport_id' => 2,
                'sport_name' => 'Basketball',
                'sport_abbreviation' => 'BK',
                'active' => 1,
                'default' => 0
            ]
        );
        Leagues::updateOrCreate(
            [
                'league_id' => 5, 
                'sport_id' => 3
            ],
            [
                'league_id' => 5,
                'league_name' => 'Major League Baseball',
                'league_abbreviation' => 'MLB',
                'league_information' => '',
                'sport_id' => 3,
                'sport_name' => 'Baseball',
                'sport_abbreviation' => 'BB',
                'active' => 1,
                'default' => 0
            ]
        );
        Leagues::updateOrCreate(
            [
                'league_id' => 7, 
                'sport_id' => 4
            ],
            [
                'league_id' => 7,
                'league_name' => 'NHL',
                'league_abbreviation' => 'NHL',
                'league_information' => '',
                'sport_id' => 4,
                'sport_name' => 'Hockey',
                'sport_abbreviation' => 'HK',
                'active' => 1,
                'default' => 0
            ]
        );
        Leagues::updateOrCreate(
            [
                'league_id' => 9, 
                'sport_id' => 5
            ],
            [
                'league_id' => 9,
                'league_name' => 'Soccer',
                'league_abbreviation' => 'SOC',
                'league_information' => '',
                'sport_id' => 5,
                'sport_name' => 'Soccer',
                'sport_abbreviation' => 'SC',
                'active' => 1,
                'default' => 0
            ]
        );
    }
}
