<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WnbaRawGame extends Model
{
    protected $table = 'wnba_raw_games';

    protected $fillable = [
        'team',
        'season',
        'game_date',
        'month',
        'opponent',
        'score',
        'ats',
        'ats_result',
        'ou',
        'is_home',
        'is_favorite',
    ];

    protected $casts = [
        'game_date' => 'date',
        'is_home' => 'boolean',
        'is_favorite' => 'boolean',
    ];

    /** Shape expected by wnba4core.blade.php JavaScript */
    public function toFrontendArray(): array
    {
        return [
            'team' => $this->team,
            'season' => $this->season,
            'date' => $this->game_date->format('Y-m-d'),
            'month' => $this->month,
            'vs' => $this->opponent,
            'score' => $this->score ?? '',
            'ats' => $this->ats ?? '',
            'ats_result' => $this->ats_result ?? '',
            'ou' => $this->ou ?? '',
            'home' => $this->is_home,
            'fav' => $this->is_favorite,
        ];
    }
}
