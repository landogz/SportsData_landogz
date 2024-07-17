<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scores extends Model
{
    use HasFactory;
    protected $fillable = [
        'event_id',
        'league_id',
        'away_rot',
        'home_rot',
        'away_score',
        'home_score',
        'away_score_ext',
        'home_score_ext',
        'description',
        'time',
        'period',
        'period_id',
        'period_summary',
        'created_at',
    ];
}
