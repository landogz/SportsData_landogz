<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MemberPromoCode extends Model
{
    protected $fillable = [
        'uuid', 'code', 'label', 'description', 'benefit_type', 'plan_code', 'grant_days',
        'tokens_bonus', 'entitled_sport', 'is_active', 'starts_at', 'ends_at',
        'daily_start_time', 'daily_end_time', 'days_of_week', 'timezone',
        'max_redemptions_total', 'max_redemptions_per_user', 'redemption_count',
        'new_users_only', 'allowed_user_ids', 'created_by', 'meta',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'days_of_week' => 'array',
        'allowed_user_ids' => 'array',
        'meta' => 'array',
        'new_users_only' => 'boolean',
    ];

    public function redemptions(): HasMany
    {
        return $this->hasMany(MemberPromoRedemption::class, 'promo_code_id');
    }
}
