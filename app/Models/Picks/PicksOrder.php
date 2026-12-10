<?php

namespace App\Models\Picks;

use Illuminate\Database\Eloquent\Model;

/**
 * One pick someone bought, and what the gateway said about it.
 *
 * A cart is one card charge covering several picks, so rows from the same
 * checkout share cart_ref and gateway_transaction_id while keeping their own
 * order_ref — a single play can be voided or refunded without touching the
 * rest of the cart.
 *
 * There is no card data here beyond the last four and the brand.
 */
class PicksOrder extends Model
{
    /**
     * Written at checkout, before the gateway is called.
     *
     * Entitles the buyer to nothing. A row still pending minutes later did not
     * finish: check charge_attempted_at to see whether the gateway was reached
     * before the request died, and run picks:reconcile-orders rather than
     * reading the status alone.
     */
    public const STATUS_PENDING = 'pending';

    /** PAW hold placed. Money is reserved, not taken. */
    public const STATUS_AUTHORIZED = 'authorized';

    /** Money taken. The only status that means the pick is paid for. */
    public const STATUS_CAPTURED = 'captured';

    /** Hold released without charging — a PAW pick that lost. */
    public const STATUS_VOIDED = 'voided';

    /** Money given back after a capture. */
    public const STATUS_REFUNDED = 'refunded';

    /** Declined, errored, or never reached the gateway. */
    public const STATUS_FAILED = 'failed';

    protected $table = 'picks_orders';

    protected $guarded = [];

    protected $casts = [
        'amount_cents' => 'integer',
        'rating_number' => 'integer',
        'user_id' => 'integer',
        'meta' => 'array',
        'captured_at' => 'datetime',
        'charge_attempted_at' => 'datetime',
    ];

    /** Paid for, so the write-up can be handed over. */
    public function isPaid(): bool
    {
        return $this->status === self::STATUS_CAPTURED;
    }

    /** A PAW hold waiting on the pick to grade. */
    public function awaitingGrade(): bool
    {
        return $this->status === self::STATUS_AUTHORIZED;
    }

    public function amountDollars(): string
    {
        return number_format($this->amount_cents / 100, 2, '.', '');
    }
}
