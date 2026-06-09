<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Mlb2026AdminPanelOverride extends Model
{
    protected $table = 'mlb2026_admin_panel_overrides';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'season_year',
        'period',
        'scope_key',
        'w',
        'l',
        'dollars',
        'updated_by',
    ];

    protected $casts = [
        'season_year' => 'integer',
        'w'           => 'integer',
        'l'           => 'integer',
        'dollars'     => 'integer',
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
