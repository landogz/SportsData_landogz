<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CfbTop24Setting extends Model
{
    protected $table = 'cfb_top24_settings';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'active_year',
    ];

    protected $casts = [
        'active_year' => 'integer',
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
