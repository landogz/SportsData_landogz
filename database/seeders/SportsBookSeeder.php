<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SportsBook;

class SportsBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SportsBook::updateOrCreate(
            [
                'sportsbook_id' => '19'
            ],
            [
                'sportsbook_id' => '19',
                'name' => 'Heritage',
                'abbreviation_one' => 'Hrtage',
                'abbreviation_two' => 'Hrtage',
            ],
        );

        SportsBook::updateOrCreate(
            [
                'sportsbook_id' => '52'
            ],
            [
                'sportsbook_id' => '52',
                'name' => 'Jazz Sportsbk',
                'abbreviation_one' => 'Jazz',
                'abbreviation_two' => 'Jazz Sportsbk',
            ],
        );
        SportsBook::updateOrCreate(
            [
                'sportsbook_id' => '158'
            ],
            [
                'sportsbook_id' => '158',
                'name' => 'BetOnLine',
                'abbreviation_one' => 'BETOL',
                'abbreviation_two' => 'BetOnLine',
            ],
        );
    }
}
