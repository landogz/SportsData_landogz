<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Mlb2026AdminIssue extends Model
{
    protected $table = 'mlb2026_admin_issues';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'grid_entry_id',
        'issue_date',
        'team_id',
        'section',
        'tab',
        'core_wl',
        'mrt_wl',
        'description',
        'display_change',
        'created_by',
    ];

    protected $casts = [
        'issue_date'     => 'date',
        'display_change' => 'boolean',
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

    public function gridEntry(): BelongsTo
    {
        return $this->belongsTo(Mlb2026AdminGridEntry::class, 'grid_entry_id');
    }
}
