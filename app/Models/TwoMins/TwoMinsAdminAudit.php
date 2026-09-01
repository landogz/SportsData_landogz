<?php

namespace App\Models\TwoMins;

use App\Models\Concerns\HasUuidKey;
use Illuminate\Database\Eloquent\Model;

class TwoMinsAdminAudit extends Model
{
    use HasUuidKey;

    protected $table = 'twomins_admin_audit';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = ['id'];

    protected $casts = [
        'row_id' => 'integer',
        'team_id' => 'integer',
        'actor_id' => 'integer',
    ];

    public const ACTION_CREATE = 'create';
    public const ACTION_UPDATE = 'update';
    public const ACTION_MOVE = 'move';
    public const ACTION_DISPLAY = 'display';
    public const ACTION_DELETE = 'delete';
    public const ACTION_ROLLOVER = 'rollover';
}
