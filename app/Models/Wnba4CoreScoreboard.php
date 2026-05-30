<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wnba4CoreScoreboard extends Model
{
    protected $table = 'wnba4core_scoreboard';

    protected $fillable = [
        'season_year',
        'wins',
        'losses',
    ];

    protected $casts = [
        'season_year' => 'integer',
        'wins'        => 'integer',
        'losses'      => 'integer',
    ];
}
