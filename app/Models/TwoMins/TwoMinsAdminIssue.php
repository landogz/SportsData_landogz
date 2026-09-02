<?php

namespace App\Models\TwoMins;

use App\Models\Concerns\HasUuidKey;
use Illuminate\Database\Eloquent\Model;

class TwoMinsAdminIssue extends Model
{
    use HasUuidKey;

    protected $table = 'twomins_admin_issues';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = ['id'];

    protected $casts = [
        'row_id' => 'integer',
        'team_id' => 'integer',
        'issue_date' => 'date',
        'display_change' => 'boolean',
        'created_by' => 'integer',
    ];
}
