<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teams extends Model
{
    use HasFactory;

    protected $table = 'teams';

    protected $fillable = [
        'team_id',
        'sport_id',
        'league_id',
        'team_name',
        'team_abbreviation',
        'team_fullname',
        'team_information',
        'logo',
    ];
}
