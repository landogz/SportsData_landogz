<?php

namespace Database\Seeders;

use App\Models\CorrlinksAccount;
use Illuminate\Database\Seeder;

class CorrlinksAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $accounts = [
            ['username' => 'wtswts112@gmail.com', 'password' => 'Keepsmiling19'],
            ['username' => 'whatsthescore247@gmail.com', 'password' => 'Smiletoday19'],
            ['username' => 'superdupercoolblue@gmail.com', 'password' => 'Smiletoday19'],
            ['username' => 'htoddfast12@gmail.com', 'password' => 'Smileagain19'],
            ['username' => 'yellowtapme19@gmail.com', 'password' => 'Smileagain19'],
            ['username' => 'greenarmyman33@gmail.com', 'password' => 'Alwayssmile33'],
            ['username' => 'cloudbluesilk25@gmail.com', 'password' => 'Alwayssmile33'],
            ['username' => 'stellardwellar@gmail.com', 'password' => 'Smileagain19'],
            ['username' => 'bluetealocean29@gmail.com', 'password' => 'Alwayssmile33'],
            ['username' => 'toontroopyellow@gmail.com', 'password' => 'Alwayssmile33'],
            ['username' => 'reddrivergone15@gmail.com', 'password' => 'Alwayssmile33'],
        ];

        foreach ($accounts as $account) {
            CorrlinksAccount::updateOrCreate(
                ['username' => $account['username']],
                ['password' => $account['password']]
            );
        }
    }
}
