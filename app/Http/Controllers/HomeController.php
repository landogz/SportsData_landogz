<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use App\Models\alltime;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // public function index(){
    //     return view('pages.home');
    // }

    public function quality(){
        return view('pages.qualifications');
    }
    
    public function blog(){
        return view('pages.blog');
    }    
    public function blogdetails(){
        return view('pages.blogs.blogdetails');
    }
    public function blogdetails1(){
        return view('pages.blogs.blogdetails1');
    }
    public function blogdetails2(){
        return view('pages.blogs.blogdetails2');
    }
    public function blogdetails3(){
        return view('pages.blogs.blogdetails3');
    }
    public function blogdetails5(){
        return view('pages.blogs.blogdetails5');
    }
    public function blogdetails6(){
        return view('pages.blogs.blogdetails6');
    }
    public function blogdetails7(){
        return view('pages.blogs.blogdetails7');
    }
    public function blogdetails8(){
        return view('pages.blogs.blogdetails8');
    }
    
    public function blogdetails9(){
        return view('pages.blogs.blogdetails9');
    }
    
    public function blogdetails10(){
        return view('pages.blogs.blogdetails10');
    }
    
    
    public function index(){

        $yesterday = Carbon::yesterday()->format('m/d');

     
        $winCount = 0;
        $lossCount = 0;
        $recordDate = null;
        $winCount_per = 0;
        $lossCount_per = 0;
        $profit_per = 0;
        $recordDate_per = null;
        $formattedRecordDate_per = '';
        $sdxwinCounts = 0;
        $sdxlossCounts = 0;
        $sdxprofit = 0;
        $sdxrecordDate = '';
        $twominwinCount = 0;
        $twominlossCount = 0;
        $twominprofit = 0;
        $twominsport = 0;
        $twominrecordDate = '';
        $fourcorewinCount = 0;
        $fourcorelossCount = 0;
        $fourcoreprofit = 0;
        $fourcorerecordDate = '';
        $fourcoresport = 0;
        $formattedRecordDate = '';
        $dateString = '';


        $winLossCounts = DB::table('alltimes')
        ->where('alltimes.sport', 'spotlight')
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

        $winLossCounts_performance = DB::table('alltimes')
        ->where('alltimes.sport', 'spotlight')
        ->where('alltimes.category', 'Yesterday')
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

        $sdxCountss = DB::table('alltimes')
        ->where('alltimes.sport', 'sdxperts')
        ->where('alltimes.category', 'sdxperts')
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

        // $twominCounts = DB::table('alltimes')
        // ->where('alltimes.sport', '2minutes')
        // ->where('alltimes.category', '2minutes')
        // ->where('alltimes.default', 1) // Adding the condition for default = 1
        // ->orderBy('date', 'desc')
        // ->limit(1)
        // ->first(); 

        // Check if there is a default = 1 record
            $defaultSport = DB::table('alltimes')
            ->where('sport', '2minutes')
            ->where('category', '2minutes')
            ->where('default', 1)
            ->orderBy('date', 'desc')
            ->limit(1)
            ->first();

            if ($defaultSport) {
            // If default = 1 exists, use this data
            $twominCounts = $defaultSport;
            
            $twominrecordDate = isset($twominCounts->date) ? Carbon::parse($twominCounts->date)->format('m/d') : null;
            $twominprofit = $twominCounts->profit;
            } else {

                  // Get the last added date from the table
            $lastAddedDate = alltime::whereNotNull('sport_name')
            ->orderBy('date', 'desc')
            ->value('date'); // Get the most recent date

        if (!$lastAddedDate) {
            return response()->json(['status' => 404, 'message' => 'No data found']);
        }

        // Use the last added date as the reference date
        $today = Carbon::parse($lastAddedDate)->format('Y-m-d');

          // Fetch and sum all records with a non-null sport_name and the last added date
            $twominCounts = alltime::whereNotNull('sport_name')
            ->where('category', '2minutes')
            ->whereDate('date', $today)
            ->selectRaw('SUM(win) as win, SUM(loss) as loss, SUM(profit) as profit')
            ->first();


            $twominrecordDate = Carbon::parse($today)->format('m/d');

            if ($twominCounts->profit > 0) {
                $twominprofit = '+' . $twominCounts->profit;
            }
            else{
                $twominprofit = $twominCounts->profit;
            }

            }

       

            // Prepare data for the view
            $twominwinCount = $twominCounts->win ?? 0; // Assuming win is a column
            $twominlossCount = $twominCounts->loss ?? 0; // Assuming loss is a column
            $twominprofit = $twominprofit ?? 0; // Assuming profit is a column
            $twominsport = $twominCounts->sport_name ?? ''; // Assuming sport_name is a column
            // $twominrecordDate = isset($twominCounts->date) ? Carbon::parse($twominCounts->date)->format('m/d') : null;


         
  
       
    // Prepare data for the view
    $winCount = $winLossCounts->win ?? 0; // Assuming win is a column
    $lossCount = $winLossCounts->loss ?? 0; // Assuming loss is a column
    $recordDate = Carbon::parse($winLossCounts->date);

    // Prepare data for the view
    $winCount_per = $winLossCounts_performance->win ?? 0; // Assuming win is a column
    $lossCount_per = $winLossCounts_performance->loss ?? 0; // Assuming loss is a column
    $profit_per = $winLossCounts_performance->profit ?? 0; // Assuming loss is a column
    $recordDate_per = Carbon::parse($winLossCounts_performance->date);
    $formattedRecordDate_per = $recordDate_per->format('m/d');

    
    // Prepare data for the view
    $sdxwinCounts = $sdxCountss->win ?? 0; // Assuming win is a column
    $sdxlossCounts = $sdxCountss->loss ?? 0; // Assuming loss is a column
    $sdxprofit = $sdxCountss->profit ?? 0; // Assuming loss is a column
    $sdxrecordDate = Carbon::parse($sdxCountss->date)->format('m/d');


    // Prepare data for the view
    // $twominwinCount = $twominCounts->win ?? 0; // Assuming win is a column
    // $twominlossCount = $twominCounts->loss ?? 0; // Assuming loss is a column
    // $twominprofit = $twominCounts->profit ?? 0; // Assuming loss is a column
    // $twominsport = $twominCounts->sport_name ?? 0; // Assuming loss is a column
    // $twominrecordDate = Carbon::parse($twominCounts->date)->format('m/d');

   
$fourcore = collect(); // Initialize as an empty collection
$fourcoreall  = 0;
    $defaultSport_core = DB::table('alltimes')
    ->where('category', '4core')
    ->where('default', 1)
    ->orderBy('id', 'desc')
    ->limit(1)
    ->first();

    if ($defaultSport_core) {
    // If default = 1 exists, use this data
    $fourcore = collect([$defaultSport_core]);
    
    $fourcoreall = 0;
    } else {

    // Retrieve the data
    $fourcore = DB::table('alltimes')
        ->whereIn('sport', ['4core CFB', '4core NFL'])
        ->where('category', '4core')
        ->orderBy('id', 'desc')
        ->limit(2)
        ->get();

        $fourcoreall = 1;
    }



// Initialize variables to hold aggregated data
$fourcorewinCount = 0;
$fourcorelossCount = 0;
$fourcoreprofit = 0;
$fourcorerecordDate = 'Week 00'; // Default value

foreach ($fourcore as $record) {
    // Sum up wins, losses, and profit
    $fourcorewinCount += $record->win ?? 0;
    $fourcorelossCount += $record->loss ?? 0;
    $fourcoreprofit += $record->profit ?? 0;

    if($fourcoreall =1){

        $fourcorerecordDate = '2024';
    }
    else{
        $fourcorerecordDate = isset($record->date_week) 
        ? 'Week ' . Carbon::parse($record->date_week)->isoWeek 
        : 'Week 00';
    }
}

if ($fourcoreprofit > 0) {
    $fourcoreprofit = '+' . $fourcoreprofit;
}

    // Format the date to 'mm/dd'
    $formattedRecordDate = $recordDate->format('m/d');
    $dateString = '';
    if ($recordDate->isToday()) {
        $dateString = 'Today';
    } else {
        $dateString = 'Y\'Day';
    }

//  dd($dateString);
        
        // Get home settings data
        $homeSettings = DB::table('home_settings')
            ->where('ID', 1)
            ->first();
        
        // Get team data if Team_ID is set
        $teamData = null;
        if ($homeSettings && $homeSettings->Team_ID && $homeSettings->Team_ID != 0) {
            $teamData = DB::table('teams')
                ->leftJoin('leagues', function($join) {
                    $join->on('teams.league_id', '=', 'leagues.league_id')
                         ->on('teams.sport_id', '=', 'leagues.sport_id');
                })
                ->select(
                    'teams.team_id',
                    'teams.team_name',
                    'teams.team_fullname',
                    'teams.logo',
                    'leagues.league_abbreviation',
                    'leagues.sport_name'
                )
                ->where('teams.team_id', $homeSettings->Team_ID)
                ->first();
        }
        
        return view('pages.home', compact( 'profit_per','winCount_per', 'lossCount_per','formattedRecordDate_per','winCount', 'lossCount','formattedRecordDate','dateString','sdxwinCounts','sdxlossCounts','sdxprofit','sdxrecordDate','twominwinCount','twominlossCount','twominprofit','twominsport','twominrecordDate','fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit','homeSettings','teamData'));
    }

    /**
     * /homev2 — work-in-progress home page (featured TODAY/YDAY card-set tabs).
     *
     * Same data as index(); only the view differs, so the two pages cannot
     * drift apart as the home query changes.
     */
    public function indexV2()
    {
        return view('pages.homev2', $this->index()->getData());
    }
}
