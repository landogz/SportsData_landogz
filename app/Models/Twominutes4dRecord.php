<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Twominutes4dRecord extends Model
{
    protected $table = 'twominutes_4d_records';

    protected $fillable = [
        'uuid',
        'sport',
        'rot',
        'tc',
        'game_date',
        'sport_week',
        'team',
        'mrt',
        'streak',
        'streak_wins',
        'streak_losses',
        'qualify_bucket',
        'is_national_tv',
        'is_top24',
        'pre_grade_streak',
        'su_grade',
        'ats_grade',
        'ou_grade',
        'graded_at',
        'loss_1',
        'loss_2',
        'loss_3',
        'type',
        'role',
        'current_line',
        'avg_line',
        'avg_ld',
        'this_year',
        'overall',
        'pct',
        'string_full',
        'ty_string',
        'criteria_num',
        'criteria_code',
        'import_batch',
        'source_filename',
    ];

    protected $casts = [
        'game_date' => 'date',
        'rot' => 'integer',
        'criteria_num' => 'integer',
        'sport_week' => 'integer',
        'streak_wins' => 'integer',
        'streak_losses' => 'integer',
        'is_national_tv' => 'boolean',
        'is_top24' => 'boolean',
        'graded_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (! $model->uuid) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
