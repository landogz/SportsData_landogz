<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class RomperMarqueeIndication extends Model
{
    protected $table = 'romper_marquee_indications';

    protected $fillable = [
        'uuid',
        'game_date',
        'slot',
        'capper',
        'play',
        'risk',
        'potential',
        'actual',
        'actual_note',
        'is_win',
        'is_loss',
    ];

    protected $casts = [
        'game_date' => 'date',
        'risk' => 'float',
        'potential' => 'float',
        'actual' => 'float',
        'is_win' => 'boolean',
        'is_loss' => 'boolean',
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
