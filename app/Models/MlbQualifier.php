<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MlbQualifier extends Model
{
    use HasFactory;

    protected $table = 'mlb_qualifiers';

    protected $fillable = [
        'game_id',
        'team_id',
        'game_date',
        'site',
        'day_record',
        'day_site_record',
        'game_number_record',
        'series_mrt_record',
        'series_site_record',
        'core_ratio',
        'mrt_ratio',
        'congruence_score',
        'qualifies',
        'direction',
        'conviction_score',
        'moneyline',
    ];

    protected $casts = [
        'game_date' => 'date',
        'qualifies' => 'boolean',
    ];

    public function game()
    {
        return $this->belongsTo(MlbGame::class, 'game_id');
    }

    public function team()
    {
        return $this->belongsTo(MlbTeam::class, 'team_id', 'team_id');
    }
}
