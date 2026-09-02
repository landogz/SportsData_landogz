<?php

namespace App\Models\TwoMins;

use App\Models\Concerns\HasUuidKey;
use Illuminate\Database\Eloquent\Model;

class TwoMinsLedgerAudit extends Model
{
    use HasUuidKey;

    protected $table = 'twomins_ledger_audit';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = ['id'];

    protected $casts = [
        'alltimes_id' => 'integer',
        'entry_date' => 'date',
        'actor_id' => 'integer',
    ];

    public const ACTION_CREATE = 'create';
    public const ACTION_UPDATE = 'update';
    public const ACTION_DELETE = 'delete';
}
