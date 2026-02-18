<?php

namespace Database\Seeders;

use App\Models\InmateAccount;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class InmateAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rows = $this->getRecords();

        foreach ($rows as $row) {
            $subExpDate = isset($row['sub_exp_date']) && $row['sub_exp_date']
                ? Carbon::parse($row['sub_exp_date'])->format('Y-m-d')
                : null;
            $smsExpRaw = $row['sms_exp_date'] ?? null;
            $smsExpDate = ($smsExpRaw && strpos($smsExpRaw, '1969-12-31') !== 0)
                ? Carbon::parse($smsExpRaw)->format('Y-m-d')
                : null;

            InmateAccount::updateOrCreate(
                ['inmate_id' => $row['inmate_id']],
                [
                    'name' => $row['name'],
                    'sub_options' => $row['sub_options'] ?? null,
                    'sub_exp_date' => $subExpDate,
                    'sms_number' => $row['sms_number'] ?? null,
                    'sms_exp_date' => $smsExpDate,
                ]
            );
        }
    }

    private function getRecords(): array
    {
        return [
            ['name' => 'ANDERSON, MARQUETTE DUANE', 'inmate_id' => '27852058', 'sub_options' => 'nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert, nfl', 'sub_exp_date' => '2022-02-28 07:28:18', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'ARAROMI, EYITAYO', 'inmate_id' => '49784280', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, golf, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-11-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BARNES, DANIEL', 'inmate_id' => '34624007', 'sub_options' => 'mlb, ufc, wnba, nascar, soccer, picks_expert, ncaafb, nba, nfl, ncaab', 'sub_exp_date' => '2023-06-25 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BEASLEY, OMAR SHARIF', 'inmate_id' => '09867041', 'sub_options' => 'nba, wnba, mlb, ufc, nascar, soccer, picks_expert', 'sub_exp_date' => '2021-08-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BENTON, JON', 'inmate_id' => '00231120', 'sub_options' => 'nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-06-16 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BERTRAM CODY MICHAEL', 'inmate_id' => '15305029', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-11-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BLACKBIRD, RICKY LOREN', 'inmate_id' => '08960046', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, golf, ufc, ncaafb, nascar, ncaab, nhl, picks_expert', 'sub_exp_date' => '2022-10-11 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'CORNETT, CHRISTOPHER BROWN', 'inmate_id' => '26642180', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-07-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'DONAVAN, JOSHUA R', 'inmate_id' => '17216026', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, ncaab, nhl, picks_expert, soccer', 'sub_exp_date' => '2022-01-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'DOTREY, MARCUS EARL', 'inmate_id' => '11259078', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, cfl, ncaafb, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-05-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'GUERRERO, MIGUEL', 'inmate_id' => '40477280', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-25 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'HAMILTON, TRINIDAD MARQUEZ', 'inmate_id' => '49071018', 'sub_options' => 'nba, wnba, mlb, ufc, nascar, soccer, picks_expert', 'sub_exp_date' => '2022-05-15 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'HERRERA, JOSEPH EARL', 'inmate_id' => '15746041', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2024-07-30 03:31:02', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JACKSON, DAVID WAYNE', 'inmate_id' => '87408020', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, golf, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-06-15 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JOHNSON, ANTONIO', 'inmate_id' => '42741037', 'sub_options' => 'nba, mlb, ufc, nascar, soccer, picks_expert', 'sub_exp_date' => '2021-08-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'KARAIDOS, COLBY RYAN', 'inmate_id' => '06466030', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'KOENIG, JOSHUA', 'inmate_id' => '48391039', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, picks_expert', 'sub_exp_date' => '2021-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'QUIJADA, YASMANI GRANJA', 'inmate_id' => '18463104', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-05-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'RAMSLAND, SHANNON LEROY', 'inmate_id' => '12906046', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-31 03:59:20', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SANTIAGO JOSE', 'inmate_id' => '49019054', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-10-31 03:59:01', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SAUNDERS, EDWARD HAROLD JR', 'inmate_id' => '11022058', 'sub_options' => 'nfl, nba, wnba, mlb, cfl, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-31 03:58:47', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SHELTON, KENNETH E', 'inmate_id' => '11685028', 'sub_options' => 'nfl, nba, wnba, mlb, golf, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SMITH, DAVONE D', 'inmate_id' => '27857016', 'sub_options' => null, 'sub_exp_date' => null, 'sms_exp_date' => null],
            ['name' => 'EUBANKS JEREMY', 'inmate_id' => '50590018', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-08-29 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'EZZELL, RANDALL', 'inmate_id' => '45228177', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, picks_expert', 'sub_exp_date' => '2022-08-31 13:13:14', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BOWEN MELVIN', 'inmate_id' => '19666078', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'RENDON, DAVID', 'inmate_id' => '72248065', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-02 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JAMEEL ASMAR FAREED', 'inmate_id' => '14659057', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-04-13 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'EDGAR III HOOPER', 'inmate_id' => '23020018', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-13 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'LAMAR NERO', 'inmate_id' => '32430034', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-12 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'CHARLES E TODD', 'inmate_id' => '76059004', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-12 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MATTHEW DALE HUDLESTON', 'inmate_id' => '11976003', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-12 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'KENNETH MARSHALL HOLCOMB', 'inmate_id' => '43568177', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-13 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JESSE DEON BLEVINS', 'inmate_id' => '99651111', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-08-22 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'KAILUA ROBERT', 'inmate_id' => '93918022', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, cfl, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-07-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'THOMAS, GREGORY', 'inmate_id' => '13328052', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'RAYMOND RYALS', 'inmate_id' => '91492020', 'sub_options' => 'mlb, golf, nfl, nba, wnba, cfl, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-13 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'TREVOR AUSTIN HOOD', 'inmate_id' => '53551177', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-10-17 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'KING TORRIE', 'inmate_id' => '17632043', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-09-11 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'ARCH JOSEPH', 'inmate_id' => '05954058', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-09-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MATTOX JEFFREY LYNN', 'inmate_id' => '13372032', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-10-21 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'THOMPSON JAMES JOSEPH', 'inmate_id' => '14697273', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-09-13 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BROWN DEON', 'inmate_id' => '61271019', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-09-18 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SIMS JOSHUA', 'inmate_id' => '77179097', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-24 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'VILLENAS-REYES DANIEL', 'inmate_id' => '55448019', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-25 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'GUAL SHARIFF', 'inmate_id' => '67503054', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, nhl, ncaab, soccer, picks_expert', 'sub_exp_date' => '2022-02-25 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'NGUYEN KHANH THE', 'inmate_id' => '38159177', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'HOLLAND KEVIN', 'inmate_id' => '57416083', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'ZAMARRIPA CARLOS H', 'inmate_id' => '50440056', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, golf, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-21 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'LE HOANG AI', 'inmate_id' => '91541011', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, picks_expert', 'sub_exp_date' => '2022-02-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'COLSTON DEANGELO', 'inmate_id' => '22488045', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'WRIGHT ANTHONY', 'inmate_id' => '55358056', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'COLLINS DEON', 'inmate_id' => '40367007', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-07 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SCHULZ ANDREW CHARLES', 'inmate_id' => '33095177', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, picks_expert, soccer', 'sub_exp_date' => '2021-11-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'HALE TERRELL', 'inmate_id' => '19113033', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-01-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'HUDSON JOSEPH DARYL', 'inmate_id' => '37134083', 'sub_options' => 'nfl, nba, wnba, mlb, cfl, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-14 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'LYNN RICKY', 'inmate_id' => '26906058', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-10-01 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SULLIVAN MATTHEW G', 'inmate_id' => '15791026', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, ncaab, nascar, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BENJAMIN LEONARD', 'inmate_id' => '57748037', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-04 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'HA TIMOTHY MINH', 'inmate_id' => '35271177', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2023-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'STEWART ARTHUR LEE', 'inmate_id' => '09200095', 'sub_options' => 'nfl, nba, wnba, mlb, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-10-05 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'PHILLIP AMMON', 'inmate_id' => '52205037', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'WHITLEY LATIE', 'inmate_id' => '57287054', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'ALCALA OSCAR JIMENEZ', 'inmate_id' => '56248112', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-04-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'CONLEY TIBA SAKURI', 'inmate_id' => '40040007', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'RUSSELL TONY', 'inmate_id' => '37562479', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, golf, soccer, picks_expert, ncaab, ncaafb', 'sub_exp_date' => '2022-01-23 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'CONTRERAS TOM', 'inmate_id' => '58770019', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-11-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'PRAY MARK', 'inmate_id' => '37202037', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'HARRIS JEROME', 'inmate_id' => '08954003', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-01-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BERNALL PAUL', 'inmate_id' => '50714018', 'sub_options' => 'nfl, nba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'POKE BOBBY', 'inmate_id' => '07430028', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'LUCAS-JACKSON HERBERT', 'inmate_id' => '23596045', 'sub_options' => 'nfl, nba, mlb, ncaafb, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BERNARD DAVID', 'inmate_id' => '20443074', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'LEDFORD JAY', 'inmate_id' => '55055048', 'sub_options' => 'nba, ncaafb, ncaab, soccer, picks_expert, nfl, mlb', 'sub_exp_date' => '2022-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'FORD ALFRED', 'inmate_id' => '69816066', 'sub_options' => 'nfl, nba, cfl, ncaafb, ncaab, picks_expert, soccer, nhl, mlb', 'sub_exp_date' => '2021-11-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'GOMEZ ANGEL', 'inmate_id' => '13802029', 'sub_options' => 'nfl, nba, mlb, ncaafb, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-12-31 00:00:00', 'sms_exp_date' => null],
            ['name' => 'Cody Wright', 'inmate_id' => '13078078', 'sub_options' => 'nfl, nba, mlb, ncaafb, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-04-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'HOLT JASON', 'inmate_id' => '51368074', 'sub_options' => 'nfl, nba, ncaafb, ncaab, nhl, picks_expert', 'sub_exp_date' => '2022-02-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'PABELLON TOMMY', 'inmate_id' => '92916071', 'sub_options' => 'nfl', 'sub_exp_date' => '2023-01-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'YURI CHACHANKO', 'inmate_id' => '08768046', 'sub_options' => 'nba, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-07 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'CARTER, DANIEL', 'inmate_id' => '49844179', 'sub_options' => 'mlb', 'sub_exp_date' => '2024-07-07 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'WATKINS, SEAN WILLIAM', 'inmate_id' => '06397003', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, cfl, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-11-30 03:57:55', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'WATTS, ALVIN III', 'inmate_id' => '08514095', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-31 03:57:39', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'WILLIAMS, PRINTESS', 'inmate_id' => '73704004', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-10-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BLAKE, JOSEPH', 'inmate_id' => '22187021', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BROESDER, KEVIN SCOTT', 'inmate_id' => '13968029', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-06-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'CAMPBELL, DAMIEN D', 'inmate_id' => '27905031', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'CARILLO, PABLO J', 'inmate_id' => '11908045', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-06-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'CRAWFORD, TREMAYNE DEON', 'inmate_id' => '58887019', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-09-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'HARREN, JEFFREY', 'inmate_id' => '59744019', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'KELLEY, RODERICK', 'inmate_id' => '14289076', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-01-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'PEGO, WAYLON JAMES', 'inmate_id' => '47225039', 'sub_options' => 'ufc, nfl, nba, wnba, cfl, mlb, nhl, ncaab, nascar, ncaafb, soccer, picks_expert', 'sub_exp_date' => '2021-08-12 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SHUE, TIMOTHY DANIEL', 'inmate_id' => '05110081', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, picks_expert', 'sub_exp_date' => '2022-06-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SPRAGUE, ROBERT D', 'inmate_id' => '40450086', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-09-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'WATERS, CHRISTOPHER WAYNE', 'inmate_id' => '43404086', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-11-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'WILLIAMS, RUDOLPH DALRON', 'inmate_id' => '40674039', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-09-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'YOUNG KALI EUSI', 'inmate_id' => '67172061', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-11-06 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BROWN, JERMINE ANTWAN', 'inmate_id' => '35052183', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-09-24 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'DEMKO, JASON', 'inmate_id' => '48963048', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-09-12 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'DUDLEY, ANTOINE', 'inmate_id' => '18261032', 'sub_options' => 'ufc, nfl, nba, wnba, cfl, mlb, picks_expert, soccer, nhl, ncaab, nascar', 'sub_exp_date' => '2021-10-11 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'IRBY III, JAMES ALLEN', 'inmate_id' => '38025037', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-10-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MARTINEZ, CHRISTOPHER', 'inmate_id' => '29153077', 'sub_options' => 'nfl, nba, wnba, mlb, golf, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MARTINEZ, GABRIEL', 'inmate_id' => '35607177', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MCCONATHA, LARRY D JR', 'inmate_id' => '77163083', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'PECK, NICOLAS', 'inmate_id' => '09710029', 'sub_options' => 'nfl, nba, wnba, mlb, cfl, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-01-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SMILEY, THRONE THOMAS', 'inmate_id' => '14654002', 'sub_options' => 'nfl, nba, wnba, mlb, cfl, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'WILSON, KEVIN RAY', 'inmate_id' => '27740045', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, cfl, ncaafb, nascar, ncaab, nhl, soccer', 'sub_exp_date' => '2022-11-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'FRANCISCO ARROYO', 'inmate_id' => '87558280', 'sub_options' => 'nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, soccer, picks_expert', 'sub_exp_date' => '2021-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JAMEY L ASHLEY', 'inmate_id' => '28668057', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-14 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JEROME CARMAN', 'inmate_id' => '16343424', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-04-15 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MICHAEL E DANGERFIELD', 'inmate_id' => '80273065', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nhl, ncaab, soccer, picks_expert, nascar', 'sub_exp_date' => '2022-02-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MILVIO DUARTE', 'inmate_id' => '35005054', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-21 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MARC S EASTON', 'inmate_id' => '35450060', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-06-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'CONRAD J GONZALEZ', 'inmate_id' => '09848040', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-04-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SHAUN GRIER', 'inmate_id' => '05641103', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-09-19 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'CASEY HOEFERT', 'inmate_id' => '09987073', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, picks_expert', 'sub_exp_date' => '2022-01-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'RODERICK K KIMBROUGH', 'inmate_id' => '10292003', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-11-30 07:44:46', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'TERRY PENNEY', 'inmate_id' => '40795074', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-05-31 00:08:55', 'sms_exp_date' => '2021-09-17 07:46:06'],
            ['name' => 'GREGORY POTTER', 'inmate_id' => '17182075', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JUSTIN SCHOLFIELD', 'inmate_id' => '14386025', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, soccer, ncaab, nhl, picks_expert', 'sub_exp_date' => '2021-10-12 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MATTHEW STOREY', 'inmate_id' => '12679062', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-12-31 07:48:46', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JOSEPH THIGPEN', 'inmate_id' => '06080090', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-10-31 07:50:05', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BRADLE WAYCASTER', 'inmate_id' => '18496058', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-11-23 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JOSEPH YOUNG', 'inmate_id' => '20283009', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-01-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BENJAMIN CASTRO', 'inmate_id' => '17161097', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-10-20 07:51:49', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JAMIE HILOW', 'inmate_id' => '13869049', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-28 10:05:43', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BRIAN L JONES', 'inmate_id' => '08665028', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-20 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'TODD LABARCA', 'inmate_id' => '38722053', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, picks_expert, soccer, nhl, ncaab, nascar, ncaafb', 'sub_exp_date' => '2022-02-28 10:10:36', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'SANTIAGO MEDINA', 'inmate_id' => '60905019', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-07-14 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'PAUL RAGUSA', 'inmate_id' => '00663748', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-07-11 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'DARRELL RIVIERE', 'inmate_id' => '39155066', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-09-02 10:15:58', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'COREY E TURNER SR', 'inmate_id' => '28354044', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MICHAEL WILLIAMS', 'inmate_id' => '49780054', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-01-31 10:18:22', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'RUBEN BLAJOS', 'inmate_id' => '56521112', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-05-11 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'RONALD CAPITO', 'inmate_id' => '81742208', 'sub_options' => 'nfl, wnba, nba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-12-26 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'ALVIN HUTCHINSON', 'inmate_id' => '07449045', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-10 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JAMES LONG', 'inmate_id' => '48489018', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'ANDREW SHANNON-DICKENS', 'inmate_id' => '08386030', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-01-31 10:26:14', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MATTHEW F THYBERG', 'inmate_id' => '47458051', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-15 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'JONATHAN TREVINO', 'inmate_id' => '30459379', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-31 10:30:20', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MICHAEL TURNER', 'inmate_id' => '57259083', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-04-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MARK R TYNES', 'inmate_id' => '05559017', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-02-28 10:33:38', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'FREEMAN D WELCH', 'inmate_id' => '11582058', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-06-25 10:36:21', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'DONTRELL R WISE', 'inmate_id' => '27900055', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-06-30 10:37:44', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'CHEN, JIA WU', 'inmate_id' => '00860111', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-09-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'GAITOR, FRANK QUINTON', 'inmate_id' => '43971074', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'HOLYFIELD, CHRISTOPHER', 'inmate_id' => '18396112', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'YALE, KEVIN J', 'inmate_id' => '20018047', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer', 'sub_exp_date' => '2021-08-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'LUCIEN, TYQUAN', 'inmate_id' => '22562014', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-04-30 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MARTINEZ, RICHARD', 'inmate_id' => '67274066', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-08-29 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'WHITE, JEFFERY J', 'inmate_id' => '99418555', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-01-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'BROWNING, MARK', 'inmate_id' => '15258171', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-11-25 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'NEALY JAMES JR', 'inmate_id' => '27499057', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2022-03-25 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'ROGANS CARY', 'inmate_id' => '17323064', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-11-16 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'MURPHY, BORIS', 'inmate_id' => '17206056', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-11-26 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'STARK, JOHN', 'inmate_id' => '19526078', 'sub_options' => 'nfl, nba, wnba, cfl, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-12-31 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
            ['name' => 'AGUIRRE-JERARDO, LUIS', 'inmate_id' => '18404032', 'sub_options' => 'nfl, nba, wnba, mlb, ufc, ncaafb, nascar, ncaab, nhl, soccer, picks_expert', 'sub_exp_date' => '2021-11-28 00:00:00', 'sms_exp_date' => '1969-12-31 19:00:00'],
        ];
    }
}
