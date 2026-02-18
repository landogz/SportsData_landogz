<?php

namespace Database\Seeders;

use App\Models\InmateFacility;
use Illuminate\Database\Seeder;

class InmateFacilitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $facilities = [
            ['name' => 'Devens FMC or satellite camp', 'address' => 'PO BOX 879', 'city' => 'AYER', 'state' => 'MA', 'zip_code' => '1432'],
            ['name' => 'Berlin FCI or satellite camp', 'address' => 'PO BOX 9000', 'city' => 'BERLIN', 'state' => 'NH', 'zip_code' => '3570'],
            ['name' => 'Danbury FCI or satellite camp', 'address' => 'ROUTE 37', 'city' => 'DANBURY', 'state' => 'CT', 'zip_code' => '6811'],
            ['name' => 'Fairton FCI or satellite camp', 'address' => 'PO BOX 420', 'city' => 'FAIRTON', 'state' => 'NJ', 'zip_code' => '8320'],
            ['name' => 'Fort Dix FCI or satellite camp', 'address' => 'PO BOX 2000', 'city' => 'JOINT BASE MDL', 'state' => 'NJ', 'zip_code' => '8640'],
            ['name' => 'Otisville FCI or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'OTISVILLE', 'state' => 'NY', 'zip_code' => '10963'],
            ['name' => 'Brooklyn MDC or satellite camp', 'address' => 'P.O. BOX 329002', 'city' => 'BROOKLYN', 'state' => 'NY', 'zip_code' => '11232'],
            ['name' => 'Ray Brook FCI or satellite camp', 'address' => 'P.O. BOX 900', 'city' => 'RAY BROOK', 'state' => 'NY', 'zip_code' => '12977'],
            ['name' => 'Loretto FCI or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'LORETTO', 'state' => 'PA', 'zip_code' => '15940'],
            ['name' => 'McKean FCI or satellite camp', 'address' => 'P.O. BOX 8000', 'city' => 'BRADFORD', 'state' => 'PA', 'zip_code' => '16701'],
            ['name' => 'Lewisburg USP or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'LEWISBURG', 'state' => 'PA', 'zip_code' => '17837'],
            ['name' => 'Allenwood Low FCI or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'WHITE DEER', 'state' => 'PA', 'zip_code' => '17887'],
            ['name' => 'Allenwood USP or satellite camp', 'address' => 'P.O. BOX 3000', 'city' => 'WHITE DEER', 'state' => 'PA', 'zip_code' => '17887'],
            ['name' => 'Allenwood Medium FCI or satellite camp', 'address' => 'P.O. BOX 2000', 'city' => 'WHITE DEER', 'state' => 'PA', 'zip_code' => '17887'],
            ['name' => 'Schuylkill FCI or satellite camp', 'address' => 'P.O. BOX 759', 'city' => 'MINERSVILLE', 'state' => 'PA', 'zip_code' => '17954'],
            ['name' => 'Canaan USP or satellite camp', 'address' => 'PO BOX 300', 'city' => 'WAYMART', 'state' => 'PA', 'zip_code' => '18472'],
            ['name' => 'Philadelphia FDC or satellite camp', 'address' => 'P.O. BOX 562', 'city' => 'PHILADELPHIA', 'state' => 'PA', 'zip_code' => '19105'],
            ['name' => 'Cumberland FCI or satellite camp', 'address' => 'PO BOX 1000', 'city' => 'CUMBERLAND', 'state' => 'MD', 'zip_code' => '21501'],
            ['name' => 'Petersburg Low FCI or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'PETERSBURG', 'state' => 'VA', 'zip_code' => '23804'],
            ['name' => 'Petersburg Medium FCI or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'PETERSBURG', 'state' => 'VA', 'zip_code' => '23804'],
            ['name' => 'Lee USP or satellite camp', 'address' => 'P.O. BOX 305', 'city' => 'JONESVILLE', 'state' => 'VA', 'zip_code' => '24263'],
            ['name' => 'McDowell FCI or satellite camp', 'address' => 'P.O.BOX 1009', 'city' => 'WELCH', 'state' => 'WV', 'zip_code' => '24801'],
            ['name' => 'Beckley FCI or satellite camp', 'address' => 'PO BOX 350', 'city' => 'BEAVER', 'state' => 'WV', 'zip_code' => '25813'],
            ['name' => 'Gilmer FCI or satellite camp', 'address' => 'PO BOX 6000', 'city' => 'GLENVILLE', 'state' => 'WV', 'zip_code' => '26351'],
            ['name' => 'Morgantown FCI or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'MORGANTOWN', 'state' => 'WV', 'zip_code' => '26507'],
            ['name' => 'Hazelton FCI or satellite camp', 'address' => 'P.O. BOX 5000', 'city' => 'BRUCETON MILLS', 'state' => 'WV', 'zip_code' => '26525'],
            ['name' => 'Hazelton USP or satellite camp', 'address' => 'PO BOX 2000', 'city' => 'BRUCETON MILLS', 'state' => 'WV', 'zip_code' => '26525'],
            ['name' => 'Butner Low FCI or satellite camp', 'address' => 'PO BOX 999', 'city' => 'BUTNER', 'state' => 'NC', 'zip_code' => '27509'],
            ['name' => 'Butner FMC or satellite camp', 'address' => 'PO BOX 1600', 'city' => 'BUTNER', 'state' => 'NC', 'zip_code' => '27509'],
            ['name' => 'Butner Medium I FCI or satellite camp', 'address' => 'PO BOX 1000', 'city' => 'BUTNER', 'state' => 'NC', 'zip_code' => '27509'],
            ['name' => 'Bennettsville FCI or satellite camp', 'address' => '52020', 'city' => 'BENNETTSVILLE', 'state' => 'SC', 'zip_code' => '29512'],
            ['name' => 'Williamsburg FCI or satellite camp', 'address' => 'P.O. BOX 340', 'city' => 'SALTERS', 'state' => 'SC', 'zip_code' => '29590'],
            ['name' => 'Edgefield FCI or satellite camp', 'address' => 'PO BOX 725', 'city' => 'EDGEFIELD', 'state' => 'SC', 'zip_code' => '29824'],
            ['name' => 'Estill FCI or satellite camp', 'address' => 'PO BOX 699', 'city' => 'ESTILL', 'state' => 'SC', 'zip_code' => '29918'],
            ['name' => 'Atlanta USP or satellite camp', 'address' => 'PO BOX 150160', 'city' => 'ATLANTA', 'state' => 'GA', 'zip_code' => '30315'],
            ['name' => 'Jesup FCI or satellite camp', 'address' => '2680 301 SOUTH', 'city' => 'JESUP', 'state' => 'GA', 'zip_code' => '31599'],
            ['name' => 'Marianna FCI or satellite camp', 'address' => 'P.O. BOX 7007', 'city' => 'MARIANNA', 'state' => 'FL', 'zip_code' => '32447'],
            ['name' => 'Pensacola FPC or satellite camp', 'address' => 'P.O. BOX 3949', 'city' => 'PENSACOLA', 'state' => 'FL', 'zip_code' => '32516'],
            ['name' => 'Miami FCI or satellite camp', 'address' => 'P.O. BOX 779800', 'city' => 'MIAMI', 'state' => 'FL', 'zip_code' => '33177'],
            ['name' => 'Coleman I USP or satellite camp', 'address' => 'PO BOX 1033', 'city' => 'COLEMAN', 'state' => 'FL', 'zip_code' => '33521'],
            ['name' => 'Coleman II USP or satellite camp', 'address' => 'PO BOX 1034', 'city' => 'COLEMAN', 'state' => 'FL', 'zip_code' => '33521'],
            ['name' => 'Coleman Low FCI or satellite camp', 'address' => 'PO BOX 1031', 'city' => 'COLEMAN', 'state' => 'FL', 'zip_code' => '33521'],
            ['name' => 'Coleman Medium FCI or satellite camp', 'address' => 'PO BOX 1032', 'city' => 'COLEMAN', 'state' => 'FL', 'zip_code' => '33521'],
            ['name' => 'Talladega FCI or satellite camp', 'address' => 'P.M.B 1000', 'city' => 'TALLADEGA', 'state' => 'AL', 'zip_code' => '35160'],
            ['name' => 'Montgomery FPC or satellite camp', 'address' => 'MAXWELL AIR FORCE BASE', 'city' => 'MONTGOMERY', 'state' => 'AL', 'zip_code' => '36112'],
            ['name' => 'Memphis FCI or satellite camp', 'address' => 'P.O. BOX 34550', 'city' => 'MEMPHIS', 'state' => 'TN', 'zip_code' => '38184'],
            ['name' => 'Yazoo City Low FCI or satellite camp', 'address' => 'P.O. BOX 5000', 'city' => 'YAZOO CITY', 'state' => 'MS', 'zip_code' => '39194'],
            ['name' => 'Yazoo City Medium FCI or satellite camp', 'address' => 'P.O. BOX 5888', 'city' => 'YAZOO CITY', 'state' => 'MS', 'zip_code' => '39194'],
            ['name' => 'Yazoo City USP or satellite camp', 'address' => 'P.O. BOX 5888', 'city' => 'YAZOO CITY', 'state' => 'MS', 'zip_code' => '39194'],
            ['name' => 'Lexington FMC or satellite camp', 'address' => 'P.O. BOX 14500', 'city' => 'LEXINGTON', 'state' => 'KY', 'zip_code' => '40512'],
            ['name' => 'Manchester FCI or satellite camp', 'address' => 'P.O. BOX 4000', 'city' => 'MANCHESTER', 'state' => 'KY', 'zip_code' => '40962'],
            ['name' => 'Ashland FCI or satellite camp', 'address' => 'P.O. BOX 6001', 'city' => 'ASHLAND', 'state' => 'KY', 'zip_code' => '41105'],
            ['name' => 'Big Sandy USP or satellite camp', 'address' => 'PO BOX 2068', 'city' => 'INEZ', 'state' => 'KY', 'zip_code' => '41224'],
            ['name' => 'McCreary USP or satellite camp', 'address' => 'P.O. BOX 3000', 'city' => 'PINE KNOT', 'state' => 'KY', 'zip_code' => '42635'],
            ['name' => 'Elkton FCI or satellite camp', 'address' => 'PO BOX 10', 'city' => 'LISBON', 'state' => 'OH', 'zip_code' => '44432'],
            ['name' => 'Terre Haute FCI or satellite camp', 'address' => 'P.O. BOX 33', 'city' => 'TERRE HAUTE', 'state' => 'IN', 'zip_code' => '47808'],
            ['name' => 'Terre Haute USP or satellite camp', 'address' => 'P.O. BOX 33', 'city' => 'TERRE HAUTE', 'state' => 'IN', 'zip_code' => '47808'],
            ['name' => 'Milan FCI or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'MILAN', 'state' => 'MI', 'zip_code' => '48160'],
            ['name' => 'Oxford FCI or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'OXFORD', 'state' => 'WI', 'zip_code' => '53952'],
            ['name' => 'Sandstone FCI or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'SANDSTONE', 'state' => 'MN', 'zip_code' => '55072'],
            ['name' => 'Duluth FPC or satellite camp', 'address' => 'PO BOX 1000', 'city' => 'DULUTH', 'state' => 'MN', 'zip_code' => '55814'],
            ['name' => 'Rochester FMC or satellite camp', 'address' => 'P.O. BOX 4000', 'city' => 'ROCHESTER', 'state' => 'MN', 'zip_code' => '55903'],
            ['name' => 'Yankton FPC or satellite camp', 'address' => 'P.O. BOX 700', 'city' => 'YANKTON', 'state' => 'SD', 'zip_code' => '57078'],
            ['name' => 'Thomson AUSP or satellite camp', 'address' => 'P.O. BOX 1002', 'city' => 'THOMSON', 'state' => 'IL', 'zip_code' => '61285'],
            ['name' => 'Pekin FCI or satellite camp', 'address' => 'P.O. BOX 5000', 'city' => 'PEKIN', 'state' => 'IL', 'zip_code' => '61555'],
            ['name' => 'Greenville FCI or satellite camp', 'address' => 'PO BOX 5000', 'city' => 'GREENVILLE', 'state' => 'IL', 'zip_code' => '62246'],
            ['name' => 'Marion USP or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'MARION', 'state' => 'IL', 'zip_code' => '62959'],
            ['name' => 'Springfield MCFP or satellite camp', 'address' => 'P.O. BOX 4000', 'city' => 'SPRINGFIELD', 'state' => 'MO', 'zip_code' => '65801'],
            ['name' => 'Leavenworth USP or satellite camp', 'address' => 'P.O. BOX 1000', 'city' => 'LEAVENWORTH', 'state' => 'KS', 'zip_code' => '66048'],
            ['name' => 'Oakdale I FCI or satellite camp', 'address' => 'P.O. BOX 5000', 'city' => 'OAKDALE', 'state' => 'LA', 'zip_code' => '71463'],
            ['name' => 'Oakdale II FCI or satellite camp', 'address' => 'P.O. BOX 5010', 'city' => 'OAKDALE', 'state' => 'LA', 'zip_code' => '71463'],
            ['name' => 'Pollock FCI or satellite camp', 'address' => 'P.O. BOX 4050', 'city' => 'POLLOCK', 'state' => 'LA', 'zip_code' => '71467'],
            ['name' => 'Pollock USP or satellite camp', 'address' => 'P.O. BOX 2099', 'city' => 'POLLOCK', 'state' => 'LA', 'zip_code' => '71467'],
            ['name' => 'Forrest City Low FCI or satellite camp', 'address' => 'PO BOX 9000', 'city' => 'FORREST CITY', 'state' => 'AR', 'zip_code' => '72336'],
            ['name' => 'Forrest City Medium FCI or satellite camp', 'address' => 'PO BOX 3000', 'city' => 'FORREST CITY', 'state' => 'AR', 'zip_code' => '72336'],
            ['name' => 'El Reno FCI or satellite camp', 'address' => 'PO BOX 1500', 'city' => 'EL RENO', 'state' => 'OK', 'zip_code' => '73036'],
            ['name' => 'Seagoville FCI or satellite camp', 'address' => 'P.O. BOX 9000', 'city' => 'SEAGOVILLE', 'state' => 'TX', 'zip_code' => '75159'],
            ['name' => 'Texarkana FCI or satellite camp', 'address' => 'P.O. BOX 7000', 'city' => 'TEXARKANA', 'state' => 'TX', 'zip_code' => '75505'],
            ['name' => 'Fort Worth FCI or satellite camp', 'address' => 'PO BOX 15330', 'city' => 'FORT WORTH', 'state' => 'TX', 'zip_code' => '76119'],
            ['name' => 'Beaumont Low FCI or satellite camp', 'address' => 'PO BOX 26020', 'city' => 'BEAUMONT', 'state' => 'TX', 'zip_code' => '77720'],
            ['name' => 'Beaumont Medium FCI or satellite camp', 'address' => 'PO BOX 26040', 'city' => 'BEAUMONT', 'state' => 'TX', 'zip_code' => '77720'],
            ['name' => 'Beaumont USP or satellite camp', 'address' => 'PO BOX 26030', 'city' => 'BEAUMONT', 'state' => 'TX', 'zip_code' => '77720'],
            ['name' => 'Three Rivers FCI or satellite camp', 'address' => 'P.O. BOX 4200', 'city' => 'THREE RIVERS', 'state' => 'TX', 'zip_code' => '78071'],
            ['name' => 'Bastrop FCI or satellite camp', 'address' => 'PO BOX 1010', 'city' => 'BASTROP', 'state' => 'TX', 'zip_code' => '78602'],
            ['name' => 'Big Spring FCI or satellite camp', 'address' => '1900 SIMLER AVE', 'city' => 'BIG SPRING', 'state' => 'TX', 'zip_code' => '79720'],
            ['name' => 'Englewood FCI or satellite camp', 'address' => '9595 WEST QUINCY AVE', 'city' => 'LITTLETON', 'state' => 'CO', 'zip_code' => '80123'],
            ['name' => 'Florence - High USP or satellite camp', 'address' => 'PO BOX 7000', 'city' => 'FLORENCE', 'state' => 'CO', 'zip_code' => '81226'],
            ['name' => 'Florence FCI or satellite camp', 'address' => 'PO BOX 6000', 'city' => 'FLORENCE', 'state' => 'CO', 'zip_code' => '81226'],
            ['name' => 'Phoenix FCI or satellite camp', 'address' => '37910 N 45TH AVE', 'city' => 'PHOENIX', 'state' => 'AZ', 'zip_code' => '85086'],
            ['name' => 'Safford FCI or satellite camp', 'address' => 'P.O. BOX 9000', 'city' => 'SAFFORD', 'state' => 'AZ', 'zip_code' => '85548'],
            ['name' => 'Tucson FCI or satellite camp', 'address' => 'P.O. BOX 23811', 'city' => 'TUCSON', 'state' => 'AZ', 'zip_code' => '85734'],
            ['name' => 'Tucson USP or satellite camp', 'address' => 'P.O. BOX 24550', 'city' => 'TUCSON', 'state' => 'AZ', 'zip_code' => '85734'],
            ['name' => 'La Tuna FCI or satellite camp', 'address' => 'PO BOX 3000', 'city' => 'ANTHONY', 'state' => 'TX', 'zip_code' => '88021'],
            ['name' => 'Terminal Island FCI or satellite camp', 'address' => 'PO BOX 3007', 'city' => 'SAN PEDRO', 'state' => 'CA', 'zip_code' => '90731'],
            ['name' => 'Victorville Medium I FCI or satellite camp', 'address' => 'P.O. BOX 3725', 'city' => 'ADELANTO', 'state' => 'CA', 'zip_code' => '92301'],
            ['name' => 'Victorville USP or satellite camp', 'address' => 'P.O. BOX 3900', 'city' => 'ADELANTO', 'state' => 'CA', 'zip_code' => '92301'],
            ['name' => 'Lompoc FCI or satellite camp', 'address' => '3600 GUARD ROAD', 'city' => 'LOMPOC', 'state' => 'CA', 'zip_code' => '93436'],
            ['name' => 'Lompoc USP or satellite camp', 'address' => '3901 KLEIN BLVD', 'city' => 'LOMPOC', 'state' => 'CA', 'zip_code' => '93436'],
            ['name' => 'Mendota FCI or satellite camp', 'address' => 'P.O. BOX 9', 'city' => 'MENDOTA', 'state' => 'CA', 'zip_code' => '93640'],
            ['name' => 'Atwater USP or satellite camp', 'address' => 'PO BOX 019001', 'city' => 'ATWATER', 'state' => 'CA', 'zip_code' => '95301'],
            ['name' => 'Herlong FCI or satellite camp', 'address' => 'PO BOX 800', 'city' => 'HERLONG', 'state' => 'CA', 'zip_code' => '96113'],
            ['name' => 'Sheridan FCI or satellite camp', 'address' => 'P.O. BOX 5000', 'city' => 'SHERIDAN', 'state' => 'OR', 'zip_code' => '97378'],
            ['name' => 'Atwater', 'address' => 'P.O. BOX 019001', 'city' => 'ATWATER', 'state' => 'CA', 'zip_code' => '95301'],
        ];

        foreach ($facilities as $facility) {
            InmateFacility::updateOrCreate(
                [
                    'name' => $facility['name'],
                    'city' => $facility['city'],
                    'state' => $facility['state'],
                ],
                [
                    'address' => $facility['address'],
                    'zip_code' => $facility['zip_code'],
                ]
            );
        }
    }
}
