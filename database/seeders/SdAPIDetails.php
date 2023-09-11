<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SdAPIDetails extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('sd_api_details')->insert([
            'client_name'   => 'SportsDataOdds',
            'client_secret' => 'aYJFmtCz9tZgV5HFTAxS9QxUfnIsTTEW0Y6mHnKf',
            'client_id'     => '9891cadf-1fa3-4d9a-9604-448e32990241',
            'username'      => 'sportsdataodds@sportsdata.com',
            'password'      => 'sportsdataodds2023',
            'token_type'    => 'Bearer',
            'hostname'      => '100.26.132.105',
            'grant_type'    => 'password'
        ]);
    }
}
