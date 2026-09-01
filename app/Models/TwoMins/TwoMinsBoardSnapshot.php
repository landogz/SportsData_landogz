<?php

namespace App\Models\TwoMins;

use App\Models\Concerns\HasUuidKey;
use Illuminate\Database\Eloquent\Model;

class TwoMinsBoardSnapshot extends Model
{
    use HasUuidKey;

    protected $table = 'twomins_board_snapshots';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = ['id'];

    protected $casts = [
        'snapshot_date' => 'date',
        'row_count' => 'integer',
        'payload' => 'array',
        'actor_id' => 'integer',
    ];
}
