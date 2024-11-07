<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nba4 extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'line',
        'home',
        'away',
        'day',
        'favs',
        'dogs',
        'dup_line', // Updated to match the migration column name
    ];
}
