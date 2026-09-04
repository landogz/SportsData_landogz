<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberPromoRedemption extends Model
{
    protected $fillable = [
        'promo_code_id', 'user_id', 'redeemed_at', 'order_uuid', 'ip_address', 'admin_override',
    ];

    protected $casts = [
        'redeemed_at' => 'datetime',
        'admin_override' => 'boolean',
    ];

    public function promo(): BelongsTo
    {
        return $this->belongsTo(MemberPromoCode::class, 'promo_code_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
