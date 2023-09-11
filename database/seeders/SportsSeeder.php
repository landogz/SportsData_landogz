<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sports;

class SportsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Sports::updateOrCreate(
            [
                'sport_id' => '1'
            ],
            [
                'sport_id' => '1',
                'sport_name' => 'Football',
                'icon' => 'fa-solid fa-football',
            ],
        );

        Sports::updateOrCreate(
            [
                'sport_id' => '2'
            ],
            [
                'sport_id' => '2',
                'sport_name' => 'Basketball',
                'icon' => 'fa-solid fa-basketball',
            ],
        );

        Sports::updateOrCreate(
            [
                'sport_id' => '3'
            ],
            [
                'sport_id' => '3',
                'sport_name' => 'Baseball',
                'icon' => 'fa-solid fa-baseball-bat-ball',
            ],
        );

        Sports::updateOrCreate(
            [
                'sport_id' => '4'
            ],
            [
                'sport_id' => '4',
                'sport_name' => 'Ice Hockey',
                'icon' => 'fa-solid fa-hockey-puck',
            ],
        );

        Sports::updateOrCreate(
            [
                'sport_id' => '5'
            ],
            [
                'sport_id' => '5',
                'sport_name' => 'FIFA',
                'icon' => 'fa-solid fa-futbol',
            ],
        );
    }
}
