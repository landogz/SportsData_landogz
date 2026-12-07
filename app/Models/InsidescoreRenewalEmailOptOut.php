<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InsidescoreRenewalEmailOptOut extends Model
{
    protected $table = 'insidescore_renewal_email_opt_outs';

    protected $fillable = [
        'email',
        'opted_out_at',
    ];

    protected $casts = [
        'opted_out_at' => 'datetime',
    ];
}
