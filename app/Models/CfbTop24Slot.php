<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CfbTop24Slot extends Model
{
    protected $table = 'cfb_top24_slots';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'year',
        'group_key',
        'slot',
        'team_key',
        'rank',
    ];

    protected $casts = [
        'year' => 'integer',
        'slot' => 'integer',
        'rank' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function (self $model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
}
