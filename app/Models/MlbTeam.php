<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MlbTeam extends Model
{
    use HasFactory;

    protected $table = 'mlb_teams';
    public $timestamps = false;

    protected $fillable = [
        'team_id',
        'name',
        'team_nickname',
        'abbreviation',
        'logo_path',
        'audit_public',
        'public_board_visible',
        'division',
        'conference',
    ];

    protected $casts = [
        'audit_public' => 'boolean',
        'public_board_visible' => 'boolean',
    ];
}
