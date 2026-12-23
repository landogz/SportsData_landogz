<?php

namespace App\Models\Picks;

use App\Support\Tokens\TokenColour;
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
        'cash_cents' => 'integer',
        'tokens_green' => 'integer',
        'tokens_yellow' => 'integer',
        'tokens_blue' => 'integer',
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

    /**
     * What this line is worth to the capper who sold it, in cents.
     *
     * Cash and green only. Yellow and blue are playbucks — the house never
     * received money for them, so there is nothing to pass on. This is the
     * basis, not the payout: whether the capper is actually paid depends on
     * how the pick graded, which is settled elsewhere.
     *
     * One token is one dollar.
     */
    public function capperBasisCents(): int
    {
        return (int) $this->cash_cents + ((int) $this->tokens_green * 100);
    }

    /**
     * capperBasisCents(), or null when the funding split cannot be trusted.
     *
     * A blank or inconsistent split is not the same as "no money came in".
     * An all-blue line reconciles and is a real zero; a line with nothing
     * recorded against its price is unknown, and must not be reported as one.
     */
    public function knownCapperBasisCents(): ?int
    {
        return $this->fundingReconciles() ? $this->capperBasisCents() : null;
    }

    /**
     * Tokens spent on this line, by colour.
     *
     * @return array<string,int>
     */
    public function tokensUsed(): array
    {
        return [
            TokenColour::GREEN => (int) $this->tokens_green,
            TokenColour::YELLOW => (int) $this->tokens_yellow,
            TokenColour::BLUE => (int) $this->tokens_blue,
        ];
    }

    /** Yellow and blue — the part no money came in for. */
    public function playbucks(): int
    {
        return (int) $this->tokens_yellow + (int) $this->tokens_blue;
    }

    /** Everything that funded this line, in cents. Should equal amount_cents. */
    public function fundingTotalCents(): int
    {
        return (int) $this->cash_cents + (array_sum($this->tokensUsed()) * 100);
    }

    /**
     * Does the recorded funding still add up to what was charged?
     *
     * A false here means the row cannot be trusted for a payout: either the
     * split was written wrong, or the price moved after it was recorded.
     * Worth finding before a capper is paid from it.
     */
    public function fundingReconciles(): bool
    {
        return $this->fundingTotalCents() === (int) $this->amount_cents;
    }

    /** Was any of this paid for with tokens? */
    public function usedTokens(): bool
    {
        return array_sum($this->tokensUsed()) > 0;
    }
}
