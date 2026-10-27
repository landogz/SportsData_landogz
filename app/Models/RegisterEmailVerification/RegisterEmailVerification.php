<?php

namespace App\Models\RegisterEmailVerification;

use Illuminate\Database\Eloquent\Model;

class RegisterEmailVerification extends Model
{
    protected $table = 'register_email_verifications';

    protected $fillable = [
        'email',
        'code_hash',
        'token',
        'expires_at',
        'verified_at',
        'consumed_at',
        'attempts',
        'ip_address',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'consumed_at' => 'datetime',
        'attempts' => 'integer',
    ];
}
