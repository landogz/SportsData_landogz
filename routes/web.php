<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::redirect('/','/home');
Route::get('/home','HomeController@index')->name('home');

Route::get('/odds', 'OddsController@index');

Route::get('/results', 'ResultsController@index');

Route::get('/allodds', 'FinalsController@index');

Route::get('/experts', 'ExpertsController@index');

Route::get('/standings', 'standingsController@index');

Route::get('/matchup', 'MatchupController@index');
<<<<<<< HEAD

=======
 
   
>>>>>>> 789eebf87813f375b5b5da5d385ae31998f4dc52
