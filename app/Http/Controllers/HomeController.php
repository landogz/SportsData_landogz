<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // public function index(){
    //     return view('pages.home');
    // }

    public function index(){
        $yesterday = Carbon::yesterday()->format('m/d');

    $winLossCounts = DB::table('nbamins')
        ->select(DB::raw('
            COUNT(CASE WHEN status = "win" THEN 1 END) as win_count,
            COUNT(CASE WHEN status = "loss" THEN 1 END) as loss_count
        '))
        ->where('game', 'yesterday')
        ->first();

        // Prepare data for the view
        $winCount = $winLossCounts->win_count;
        $lossCount = $winLossCounts->loss_count;

        return view('pages.home', compact( 'winCount', 'lossCount','yesterday'));
    }
}
