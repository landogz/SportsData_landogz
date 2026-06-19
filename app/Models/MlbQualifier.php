<?php

namespace App\Models;

use Carbon\Carbon;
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
        'qualifies_core',
        'qualifies_mrt',
        'direction',
        'conviction_score',
        'moneyline',
        'recertify_flag',
        'ratio_trend',
        'ratio_trend_delta',
        'tabulation_display',
        'mrt_dual_display',
        'category_mrt_json',
    ];

    protected $casts = [
        'game_date' => 'date',
        'qualifies' => 'boolean',
        'qualifies_core' => 'boolean',
        'qualifies_mrt' => 'boolean',
        'recertify_flag' => 'boolean',
        'ratio_trend_delta' => 'decimal:2',
        'category_mrt_json' => 'array',
    ];

    public function game()
    {
        return $this->belongsTo(MlbGame::class, 'game_id');
    }

    public function team()
    {
        return $this->belongsTo(MlbTeam::class, 'team_id', 'team_id');
    }

    /**
     * W / L / P for this team in the linked game when final, for last-column result icons.
     * Prefers final scores; falls back to result_home/result_away. Null if the game is not final.
     */
    public function teamResultCode(): ?string
    {
        if (! $this->relationLoaded('game')) {
            $this->load('game');
        }
        $game = $this->game;
        if (! $game) {
            return null;
        }

        $gameDay = $game->game_date?->format('Y-m-d') ?? (string) $game->game_date;
        $isPastDate = $gameDay !== '' && $gameDay < Carbon::today()->format('Y-m-d');
        if (! $game->is_final && ! $isPastDate) {
            return null;
        }

        $h = $game->score_home;
        $a = $game->score_away;
        if ($h !== null && $a !== null) {
            $ih = (int) $h;
            $ia = (int) $a;
            if ($ih === $ia) {
                return 'P';
            }
            if ($this->site === 'home') {
                return $ih > $ia ? 'W' : 'L';
            }
            return $ia > $ih ? 'W' : 'L';
        }

        $r = $this->site === 'home' ? $game->result_home : $game->result_away;
        if ($r === null || $r === '') {
            return null;
        }

        return strtoupper((string) $r);
    }
}
