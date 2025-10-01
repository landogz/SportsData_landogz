<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class nfltouchdownController extends Controller
{
    public function index(){
        return view('pages.nfltouchdown');
    }

    public function indexTwo(){
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear NFL')
        ->where('alltimes.category', '4core')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 

        
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';



    return view('pages.nfltouchdown-2', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs');
    }

    public function index2024(){

        $fourcore = DB::table('alltimes')
        // ->where('alltimes.sport', '4core NFL')
        // ->where('alltimes.category', '4core')
        ->where('id', '343')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 

        
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';

    return view('pages.nfltouchdown-2024', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs2023');
    }

    public function index2025(){

        $fourcore = DB::table('alltimes')
        // ->where('alltimes.sport', '4core NFL')
        // ->where('alltimes.category', '4core')
        ->where('id', '343')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 


    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';

    return view('pages.nfltouchdown-2025', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs2023');
    }

    public function index2025_reg(){

        $fourcore = DB::table('alltimes')
        // ->where('alltimes.sport', '4core NFL')
        // ->where('alltimes.category', '4core')
        ->where('id', '343')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 

                  $teamIds = [
        'dallas-cowboys'        => 3,
        'ny-giants'             => 4,
        'PHILADELPHIA-EAGLES'   => 2,
        'WASHINGTON-COMMANDERS' => 1,
        'CHICAGO-BEARS'         => 5,
        'DETROIT-LIONS'         => 7,
        'GREEN-BAY-PACKERS'     => 6,
        'MINNESOTA-VIKINGS'     => 8,
        'ATLANTA-FALCONS'       => 11,
        'CAROLINA-PANTHERS'     => 10,
        'NEW-ORLEANS-SAINTS'    => 9,
        'TAMPA-BAY-BUCANEERS'   => 12,
        'ARIZONA-CARDINALS'     => 16,
        'LA-RAMS'               => 14,
        'SAN-FRANCISCO-49ERS'   => 13,
        'SEATTLE-SEAHAWKS'      => 15,
        'BUFFALO-BILLS'         => 20,
        'MIAMI-DOLPHINS'        => 17,
        'NEW-ENGLAND-PATRIOTS'  => 18,
        'NEW-YORK-JETS'         => 19,
        'BALTIMORE-RAVENS'      => 22,
        'CINCINNATI-BENGALS'    => 24,
        'CLEVELAND-BROWNS'      => 21,
        'PITTSBURGH-STEELERS'   => 23,
        'HOUSTON-TEXANS'        => 26,
        'INDIANAPOLIS-COLTS'    => 25,
        'JACKSONVILLE-JAGUARS'  => 28,
        'TENNESSEE-TITANS'      => 27,
        'DENVER-BRONCOS'        => 32,
        'KANSAS-CITY-CHIEFS'    => 30,
        'LAS-VEGAS-RAIDERS'     => 31,
        'LOS-ANGELES-CHARGERS'  => 29,

    ];

    $weatherData = [];
    foreach ($teamIds as $team => $id) {
        // $response = Http::get("https://sportsdata.com/api/weather/0");
         $response = Http::get("http://test.sportsdataodds.com/api/weather/{$id}");
        $weatherData[$team] = $response->json();
    }
        
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';

    return view('pages.nfltouchdown-2025_reg', compact('fourcorewinCount','weatherData','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs2023');
    }


}
