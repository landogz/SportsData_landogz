<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class nbamins extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'category',
        'mrt',
        'one_loss',
        'two_loss',
        'type',
        'the_category',
        'line',
        'play_on',
        'avg_line',
        'avg_ldiff',
        'ytd',
        'status',
        'Game_Number',
        'ytd_date',
        'ytd_win',
        'ytd_loss',

    ];
}
 