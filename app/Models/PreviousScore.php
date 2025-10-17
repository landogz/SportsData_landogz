<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreviousScore extends Model
{
    protected $table = 'previous_scores';
    protected $primaryKey = 'id';
    public $timestamps = false; // since table has no created_at / updated_at

    protected $fillable = [
        'event_id',
        'team_id',
        'team_name',
        'game_date',
        'su',
        'pf_pa',
        'line',
        'role',
        'ou',
        'rvng',
    ];
}
