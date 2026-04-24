<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MlbGame extends Model
{
    use HasFactory;

    protected $table = 'mlb_games';

    protected $fillable = [
        'event_id',
        'donbest_event_id',
        'game_date',
        'game_time',
        'home_team_id',
        'away_team_id',
        'game_number_in_series',
        'series_id',
        'moneyline_home',
        'moneyline_away',
        'score_home',
        'score_away',
        'result_home',
        'result_away',
        'is_final',
        'day_of_week',
    ];

    protected $casts = [
        'game_date' => 'date',
        'is_final'  => 'boolean',
    ];

    public function homeTeam()
    {
        return $this->belongsTo(MlbTeam::class, 'home_team_id', 'team_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(MlbTeam::class, 'away_team_id', 'team_id');
    }
}
