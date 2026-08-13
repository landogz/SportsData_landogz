<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\WeatherForecast;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// Route::apiResource('getWeather', WeatherForecast::class);
Route::get('/weather/{id}', [WeatherForecast::class, 'weather']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// MLB 2026 long-poll feed for the mlb2mins frontend
Route::get('/mlb/poll', [App\Http\Controllers\Mlb2026Controller::class, 'poll']);
Route::get('/mlb/snapshot', [App\Http\Controllers\Mlb2026Controller::class, 'snapshot']);
Route::get('/mlb/matrix-snapshot', [App\Http\Controllers\MLBmins::class, 'matrixSnapshot']);

/* SDX Schedule Book — current-quarter game selection (3 games for the quarter in play). */
Route::post('/cfb/schedule-quarter', [App\Http\Controllers\CfbScheduleQuarterController::class, 'fromPayload']);
Route::get('/cfb/schedule-quarter/{teamId}', [App\Http\Controllers\CfbScheduleQuarterController::class, 'forTeam'])
    ->whereNumber('teamId');
