<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MlbMrt extends Model
{
    use HasFactory;

    protected $table = 'mlb_mrt';
    public $timestamps = false;

    protected $fillable = [
        'team_id',
        'metric',
        'wins',
        'losses',
        'streak_w',
        'streak_l',
        'streak_direction',
        'sequence',
    ];

    protected $casts = [
        'sequence' => 'array',
    ];
}
