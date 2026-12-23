<?php

namespace App\Models\Tokens;

use Illuminate\Database\Eloquent\Model;

/**
 * One movement of one colour. Append-only: nothing edits or deletes a row here.
 * A mistake is corrected by writing the opposite entry with reason 'adjust',
 * so the history still shows what happened and who undid it.
 */
class TokenLedgerEntry extends Model
{
    protected $table = 'token_ledger_entries';

    protected $guarded = [];

    protected $casts = [
        'user_id' => 'integer',
        'actor_id' => 'integer',
        'delta' => 'integer',
        'balance_after' => 'integer',
        'meta' => 'array',
    ];

    public function isCredit(): bool
    {
        return $this->delta > 0;
    }

    /** One token is one dollar. */
    public function deltaDollars(): string
    {
        return number_format(abs($this->delta), 0).($this->delta < 0 ? ' out' : ' in');
    }
}
