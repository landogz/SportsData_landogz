<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsidescoreCheckoutOrder extends Model
{
    protected $table = 'insidescore_checkout_orders';

    protected $fillable = [
        'uuid',
        'user_id',
        'inmate_account_id',
        'inmate_number',
        'inmate_name',
        'inmate_facility_id',
        'membership_code',
        'package_code',
        'amount',
        'currency',
        'status',
        'paypal_order_id',
        'paypal_capture_id',
        'paid_at',
        'activated_at',
        'membership_expires_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'activated_at' => 'datetime',
        'membership_expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function inmateAccount(): BelongsTo
    {
        return $this->belongsTo(InmateAccount::class, 'inmate_account_id');
    }

    public function inmateFacility(): BelongsTo
    {
        return $this->belongsTo(InmateFacility::class, 'inmate_facility_id');
    }
}
