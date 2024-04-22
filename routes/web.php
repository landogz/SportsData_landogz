<?php

use Illuminate\Support\Facades\Route;
use App\Https\Controller\nfltouchdownController;
use App\Http\Controllers\ProxyController;
use App\Http\Controllers\AdminController;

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
Route::get('/finalscore', 'OddsController@index_finals');
Route::post('/odds/get-odds', 'OddsController@getOddsData');

Route::get('/results', 'ResultsController@index');

Route::get('/finals', 'Finals_resultsController@index');

Route::get('/allodds', 'FinalsController@index');

Route::get('/experts', 'ExpertsController@index');

Route::get('/standings', 'standingsController@index');

Route::get('/matchup', 'MatchupController@index');

Route::get('/nfltouchdown', 'nfltouchdownController@indexTwo');


Route::get('/nba2mins', 'NBAmins@index');
Route::get('/nba2minsou', 'NBAmins@nba2minsou');

Route::get('/nba2minsy', 'NBAmins@index1');
Route::get('/nba2minsouy', 'NBAmins@nba2minsou1');


	Route::controller(AuthLoginRegisterController::class)->group(function() {
    Route::get('/register', 'register')->name('register');
    Route::post('/store_user', 'store_user')->name('store_user');
    Route::get('/login', 'login')->name('login');
    Route::post('/authenticate', 'authenticate')->name('authenticate');
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/sousettings', 'sousettings')->name('sousettings');
    Route::post('/logout', 'logout')->name('logout');


	Route::post('/store', [AdminController::class, 'store'])->name('store');

	Route::get('/fetchall', [AdminController::class, 'fetchAll'])->name('fetchAll');
	Route::get('/fetchAll_bad', [AdminController::class, 'fetchAll_bad'])->name('fetchAll_bad');
	Route::get('/fetchAll_ugly', [AdminController::class, 'fetchAll_ugly'])->name('fetchAll_ugly');

	Route::get('/fetchAll_yday', [AdminController::class, 'fetchAll_yday'])->name('fetchAll_yday');
	Route::get('/fetchAll_bad_yday', [AdminController::class, 'fetchAll_bad_yday'])->name('fetchAll_bad_yday');
	Route::get('/fetchAll_ugly_yday', [AdminController::class, 'fetchAll_ugly_yday'])->name('fetchAll_ugly_yday');

	Route::get('/fetchAll_overs', [AdminController::class, 'fetchAll_overs'])->name('fetchAll_overs');
	Route::get('/fetchAll_unders', [AdminController::class, 'fetchAll_unders'])->name('fetchAll_unders');

	Route::get('/fetchAll_overs_yday', [AdminController::class, 'fetchAll_overs_yday'])->name('fetchAll_overs_yday');
	Route::get('/fetchAll_unders_yday', [AdminController::class, 'fetchAll_unders_yday'])->name('fetchAll_unders_yday');


	Route::delete('/setYesterday', [AdminController::class, 'setYesterday'])->name('setYesterday');

	Route::delete('/delete', [AdminController::class, 'delete'])->name('delete');
	Route::get('/edit', [AdminController::class, 'edit'])->name('edit');
	Route::post('/update', [AdminController::class, 'update'])->name('update');


	Route::get('/fetchsettings', [AdminController::class, 'fetchSettings'])->name('fetchSettings');
	Route::get('/fetchSettings_yday', [AdminController::class, 'fetchSettings_yday'])->name('fetchSettings_yday');
	Route::get('/fetchsettings_sou', [AdminController::class, 'fetchsettings_sou'])->name('fetchsettings_sou');
	Route::get('/fetchSettings_sou_yday', [AdminController::class, 'fetchSettings_sou_yday'])->name('fetchSettings_sou_yday');
	Route::get('/editSettings', [AdminController::class, 'editSettings'])->name('editSettings');
	Route::post('/updateSettings', [AdminController::class, 'updateSettings'])->name('updateSettings');

});



Route::get('/cfbplayoffs', 'cfbtouchdownController@index');

Route::get('/fetch-data', [ProxyController::class, 'fetchData']);
Route::get('/fetch-matchuphelper', [ProxyController::class, 'fetchMatchHelper']);
Route::get('/getlogo/{id}', [ProxyController::class, 'get_logo']);
Route::get('/fetch-data-api', [ProxyController::class, 'fetchData_api']);

// Route::get('/nfltouchdown-2', 'nfltouchdownController@indexTwo');
