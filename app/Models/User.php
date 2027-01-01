<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'privilege',
        'image',
        'ip_address',
        'last_login_at',
        'subscription_plan',
        'subscription_expires_at',
        'permission_level',
        'entitled_sports',
        'tokens_purchased',
        'tokens_bonus',
        'tokens_makeup',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'subscription_expires_at' => 'datetime',
        'entitled_sports' => 'array',
        'permission_level' => 'integer',
    ];

    public function hasActiveSubscription(): bool
    {
        return $this->subscription_expires_at
            && $this->subscription_expires_at->isFuture()
            && filled($this->subscription_plan);
    }

    public function isPaid(): bool
    {
        if ($this->hasActiveSubscription()) {
            return true;
        }

        if ((int) $this->permission_level < 1) {
            return false;
        }

        // A past expiry ends a bought plan even if the flag was left on.
        // No expiry date means an admin set the flag by hand.
        return ! $this->subscription_expires_at || $this->subscription_expires_at->isFuture();
    }

    /**
     * @return list<string>
     */
    public function entitledSportsList(): array
    {
        $raw = $this->entitled_sports;
        if (! is_array($raw)) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn ($s) => strtolower(trim((string) $s)),
            $raw
        )));
    }

    public function canAccessProduct(string $product): bool
    {
        return app(\App\Services\MemberAccess\MemberAccessService::class)
            ->canView($this, $product, 'full');
    }

    public function tokensTotal(): int
    {
        return (int) $this->tokens_purchased
            + (int) $this->tokens_bonus
            + (int) $this->tokens_makeup;
    }
}
