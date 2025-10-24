<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class cfbtouchdownController extends Controller
{
    public function index(){
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', '4core CFB')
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



    return view('pages.cfbplayoffs', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs');
    }

    public function index2025(){
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear CFB')
        ->where('alltimes.category', '4core')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 

       $teamIds = [
        'TEXAS'      => 49,
        'PENN-ST'    => 57,
        'GEORGIA'    => 107,
        'OHIO-STATE' => 56,
        'CLEMSON'    => 35,
        'LSU'        => 117,
        'MIAMI'      => 65,
        'NOTRE-DAME' => 137,
        'ALABAMA'    => 116,
        'OREGON'     => 97,
        'SOUTH-CAROLINA' => 111,
        'TEXAS-A-M'  => 50,
        'SMU'        => 133,
        'FLORIDA1'   => 108,
        'KANSAS-ST'  => 43,
        'MICHIGAN'   => 59,
        'BYU'        => 121,
        'ILLINOIS'   => 64,
        'IOWA'       => 58,
        'MISSOURI'   => 45,
        'OKLAHOMA'   => 48,
        'AUBURN'     => 113,
        'USC'        => 104,
        'ARIZONA-STATE' => 99,

    ];

    $weatherData = [];
    $injuriesData = [];
    $marginsData = [];
    foreach ($teamIds as $team => $id) {
        // Weather data
        $weatherData[$team] = "";
        
        // Fetch real injuries data from database
        $injuries = DB::table('injuries')
            ->where('team_id', $id)
            ->where('Active', 'yes')
            ->where('sport', 'CFB')
            ->get();
        
        $injuriesData[$team] = [
            'injured_players' => $injuries->map(function($injury) {
                return [
                    'name' => $injury->first_name . ' ' . $injury->last_name,
                    'position' => $injury->position,
                    'status' => $injury->status,
                    'id' => $injury->id
                ];
            })->toArray(),
            'total_injured' => $injuries->count()
        ];
        
        // Fetch margins data from database
        $margins = DB::table('margins')
            ->where(function($query) use ($id) {
                $query->where('team_id', $id)
                      ->orWhere('opposite_team_id', $id);
            })
            ->where('sport', 'CFB')
            ->get();
        
        $marginsData[$team] = $margins->map(function($margin) use ($id) {
            // Determine image display based on result
            $image_display = 'null.png';
            switch ($margin->result) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png';
                    break;
            }
            
            // Get team logo based on team_id
            $teamLogo = '';
            if ($margin->team_id) {
                // Fetch team logo from teams table or use a mapping
                $team = DB::table('teams')->where('team_id', $margin->logo)->first();
                if ($team && isset($team->logo)) {
                    $teamLogo = $team->logo;
                } 
            }
            
            return [
                'id' => $margin->id,
                'duplicate' => $margin->duplicate,
                'rot1' => $margin->rot1,
                'rot2' => $margin->rot2,
                'team_id' => $margin->team_id,
                'opposite_team_id' => $margin->opposite_team_id,
                'text1' => $margin->text1,
                'text2' => $margin->text2,
                'text3' => $margin->text3,
                'text4' => $margin->text4,
                'logo' => $margin->logo,
                'team_logo' => $teamLogo,
                'result' => $margin->result,
                'rating' => $margin->rating,
                'sport' => $margin->sport,
                'created_at' => $margin->created_at,
                'updated_at' => $margin->updated_at,    
                'title' => $margin->team_id == $id ? $margin->text1 : $margin->text3,
                'synopsis' => $margin->team_id == $id ? $margin->text2 : $margin->text4,
                'image_display' => $image_display
            ];
        })->toArray();
    }

    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';


    return view('pages.cfbplayoffs2025', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit','weatherData','injuriesData','marginsData'));
   
        // return view('pages.cfbplayoffs');
    }

    public function index2024(){
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear CFB')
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



    return view('pages.cfbplayoffs2024', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs');
    }

    public function index2023(){

        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear CFB')
        ->where('alltimes.category', '4core')
        // ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

        
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';



    return view('pages.cfbplayoffs2023', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs2023');
    }

    public function iowa() {
        // Load margins data for Iowa
        $margins = DB::table('margins')
            ->where('team', 'IOWA')
            ->get()
            ->map(function($margin) {
                return [
                    'id' => $margin->id,
                    'text1' => $margin->text1,
                    'text2' => $margin->text2,
                    'synopsis' => $margin->text2, // Use text2 as synopsis
                    'rating' => $margin->rating ?? '1',
                    'result' => $margin->result ?? '',
                    'image_display' => $margin->image_display ?? 'null.png'
                ];
            })
            ->toArray();

        // Load injuries data for Iowa
        $injuries = DB::table('injuries')
            ->where('team', 'IOWA')
            ->first();

        $injuriesData = null;
        if ($injuries) {
            $injuriesData = [
                'injured_players' => json_decode($injuries->injured_players ?? '[]', true)
            ];
        }

        return view('pages.sub-tables-cfb-2025_reg_seasons.IOWA', compact('margins', 'injuries'));
    }

}
