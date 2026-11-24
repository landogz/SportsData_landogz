<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class alltime extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'date_week',
        'win',
        'loss',
        'profit',
        'category',
        'sport',
        'sport_name',
        'wager_type',
        'season_year',
        'default'
    ];
}
