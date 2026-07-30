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
        'team',
        'mrt',
        'streak',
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
