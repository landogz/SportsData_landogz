<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Mlb2026AdminGridEntry extends Model
{
    protected $table = 'mlb2026_admin_grid_entries';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'entry_date',
        'team_id',
        'section',
        'tab',
        'core_wl',
        'mrt_wl',
        'field_overrides',
        'hidden',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'entry_date'      => 'date',
        'field_overrides' => 'array',
        'hidden'          => 'boolean',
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

    public function issues(): HasMany
    {
        return $this->hasMany(Mlb2026AdminIssue::class, 'grid_entry_id');
    }
}
