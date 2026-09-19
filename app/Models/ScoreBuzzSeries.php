<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A single head-to-head meeting in a team's Score Buzz series history.
 * Seeded from the curated series feed by the scorebuzz:import command.
 */
class ScoreBuzzSeries extends Model
{
    protected $table = 'score_buzz_series';

    protected $fillable = [
        'team_id', 'league', 'foe_name', 'game_date',
        'line', 'team_score', 'foe_score',
        'su', 'ats', 'ou_line', 'ou_ats', 'rvng', 'played', 'row_order',
    ];

    protected $casts = [
        'game_date'  => 'date',
        'played'     => 'boolean',
        'line'       => 'float',
        'ou_line'    => 'float',
    ];
}
