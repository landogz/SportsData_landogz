<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HeaderWingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing data
        DB::table('header_wings')->truncate();

        // NFC East
        DB::table('header_wings')->insert([
            'division_name' => 'NFC East',
            'conference' => 'NFC',
            'season_type' => 'regseason',
            'year' => '2025',
            'non_div_hf' => '2-1',
            'non_div_rf' => '2-1',
            'non_div_hd' => '2-1',
            'non_div_rd' => '2-3',
            'su' => '11-12',
            'ats' => '12-12',
            'ou' => '11-12',
            'division_rank' => '6',
            'division_full_name' => 'NFC East Division',
            'vs_divisions' => json_encode([
                ['division' => 'NFC East', 'hf' => '0-1', 'rf' => '0-1', 'hd' => '1-0', 'rd' => '0-1'],
                ['division' => 'NFC North', 'hf' => '1-1', 'rf' => '1-0', 'hd' => '1-1', 'rd' => '1-0'],
                ['division' => 'AFC West', 'hf' => '1-2', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '2-1']
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // NFC North
        DB::table('header_wings')->insert([
            'division_name' => 'NFC North',
            'conference' => 'NFC',
            'season_type' => 'regseason',
            'year' => '2025',
            'non_div_hf' => '3-2',
            'non_div_rf' => '2-3',
            'non_div_hd' => '1-0',
            'non_div_rd' => '3-1',
            'su' => '13-7',
            'ats' => '12-9',
            'ou' => '12-8',
            'division_rank' => '2',
            'division_full_name' => 'NFC North Division',
            'vs_divisions' => json_encode([
                ['division' => 'NFC North', 'hf' => '2-0', 'rf' => '1-0', 'hd' => '0-1', 'rd' => '0-2'],
                ['division' => 'NFC East', 'hf' => '1-0', 'rf' => '0-1', 'hd' => '1-0', 'rd' => '1-0'],
                ['division' => 'AFC North', 'hf' => '2-1', 'rf' => '0-1', 'hd' => '0-0', 'rd' => '1-0']
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // NFC South
        DB::table('header_wings')->insert([
            'division_name' => 'NFC South',
            'conference' => 'NFC',
            'season_type' => 'regseason',
            'year' => '2025',
            'non_div_hf' => '4-1',
            'non_div_rf' => '0-0',
            'non_div_hd' => '2-4',
            'non_div_rd' => '5-3',
            'su' => '12-11',
            'ats' => '13-10',
            'ou' => '12-11',
            'division_rank' => '4',
            'division_full_name' => 'NFC South Division',
            'vs_divisions' => json_encode([
                ['division' => 'NFC South', 'hf' => '', 'rf' => '1-1', 'hd' => '1-1', 'rd' => '0-0'],
                ['division' => 'NFC West', 'hf' => '1-0', 'rf' => '0-0', 'hd' => '0-2', 'rd' => '1-1'],
                ['division' => 'AFC East', 'hf' => '0-1', 'rf' => '1-1', 'hd' => '1-1', 'rd' => '1-1']
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // NFC West
        DB::table('header_wings')->insert([
            'division_name' => 'NFC West',
            'conference' => 'NFC',
            'season_type' => 'regseason',
            'year' => '2025',
            'non_div_hf' => '3-4',
            'non_div_rf' => '4-0',
            'non_div_hd' => '0-0',
            'non_div_rd' => '2-2',
            'su' => '14-10',
            'ats' => '14-10',
            'ou' => '13-11',
            'division_rank' => '1',
            'division_full_name' => 'NFC West Division',
            'vs_divisions' => json_encode([
                ['division' => 'NFC West', 'hf' => '0-2', 'rf' => '2-0', 'hd' => '0-2', 'rd' => '2-0'],
                ['division' => 'NFC South', 'hf' => '1-1', 'rf' => '2-0', 'hd' => '0-0', 'rd' => '0-1'],
                ['division' => 'AFC South', 'hf' => '2-1', 'rf' => '1-0', 'hd' => '0-0', 'rd' => '2-0']
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // AFC East
        DB::table('header_wings')->insert([
            'division_name' => 'AFC East',
            'conference' => 'AFC',
            'season_type' => 'regseason',
            'year' => '2025',
            'non_div_hf' => '1-3',
            'non_div_rf' => '1-0',
            'non_div_hd' => '3-1',
            'non_div_rd' => '2-2',
            'su' => '9-15',
            'ats' => '12-12',
            'ou' => '14-10',
            'division_rank' => '7',
            'division_full_name' => 'AFC East Division',
            'vs_divisions' => json_encode([
                ['division' => 'AFC East', 'hf' => '0-1', 'rf' => '3-1', 'hd' => '1-3', 'rd' => '1-0'],
                ['division' => 'AFC North', 'hf' => '0-0', 'rf' => '1-1', 'hd' => '2-1', 'rd' => '0-0'],
                ['division' => 'NFC South', 'hf' => '1-1', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '1-0']
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // AFC North
        DB::table('header_wings')->insert([
            'division_name' => 'AFC North',
            'conference' => 'AFC',
            'season_type' => 'regseason',
            'year' => '2025',
            'non_div_hf' => '1-2',
            'non_div_rf' => '1-3',
            'non_div_hd' => '1-3',
            'non_div_rd' => '2-4',
            'su' => '8-15',
            'ats' => '8-15',
            'ou' => '14-9',
            'division_rank' => '8',
            'division_full_name' => 'AFC North Division',
            'vs_divisions' => json_encode([
                ['division' => 'AFC North', 'hf' => '2-0', 'rf' => '0-1', 'hd' => '1-0', 'rd' => '0-2'],
                ['division' => 'AFC East', 'hf' => '0-1', 'rf' => '0-0', 'hd' => '2-2', 'rd' => '1-2'],
                ['division' => 'NFC North', 'hf' => '0-1', 'rf' => '0-0', 'hd' => '2-2', 'rd' => '0-2']
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // AFC South
        DB::table('header_wings')->insert([
            'division_name' => 'AFC South',
            'conference' => 'AFC',
            'season_type' => 'regseason',
            'year' => '2025',
            'non_div_hf' => '3-3',
            'non_div_rf' => '1-0',
            'non_div_hd' => '2-1',
            'non_div_rd' => '3-4',
            'su' => '12-11',
            'ats' => '12-11',
            'ou' => '10-12',
            'division_rank' => '5',
            'division_full_name' => 'AFC South Division',
            'vs_divisions' => json_encode([
                ['division' => 'AFC South', 'hf' => '2-0', 'rf' => '1-0', 'hd' => '0-1', 'rd' => '0-2'],
                ['division' => 'AFC West', 'hf' => '1-0', 'rf' => '0-0', 'hd' => '2-0', 'rd' => '1-1'],
                ['division' => 'NFC West', 'hf' => '0-3', 'rf' => '1-1', 'hd' => '0-1', 'rd' => '2-2']
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // AFC West
        DB::table('header_wings')->insert([
            'division_name' => 'AFC West',
            'conference' => 'AFC',
            'season_type' => 'regseason',
            'year' => '2025',
            'non_div_hf' => '3-3',
            'non_div_rf' => '1-5',
            'non_div_hd' => '1-1',
            'non_div_rd' => '2-2',
            'su' => '13-11',
            'ats' => '10-14',
            'ou' => '8-15',
            'division_rank' => '3',
            'division_full_name' => 'AFC West Division',
            'vs_divisions' => json_encode([
                ['division' => 'AFC West', 'hf' => '1-0', 'rf' => '1-1', 'hd' => '0-1', 'rd' => '1-1'],
                ['division' => 'AFC South', 'hf' => '1-1', 'rf' => '1-1', 'hd' => '0-1', 'rd' => '1-1'],
                ['division' => 'AFC East', 'hf' => '0-1', 'rf' => '1-1', 'hd' => '0-1', 'rd' => '1-1']
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
