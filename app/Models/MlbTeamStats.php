<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MlbTeamStats extends Model
{
    use HasFactory;

    protected $table = 'mlb_team_stats';
    public $timestamps = false;

    protected $guarded = ['id'];
}
