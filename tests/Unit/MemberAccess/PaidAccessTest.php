<?php

namespace Tests\Unit\MemberAccess;

use App\Models\User;
use App\Services\MemberAccess\MemberAccessService;
use Tests\TestCase;

class PaidAccessTest extends TestCase
{
    private function user(array $attrs): User
    {
        return (new User)->forceFill($attrs + [
            'id' => 9,
            'privilege' => 'User',
            'permission_level' => 0,
        ]);
    }

    public function test_active_expired_and_admin_granted_access(): void
    {
        config(['member_access.enforce' => true]);
        $access = app(MemberAccessService::class);

        $active = $this->user([
            'subscription_plan' => 'daily',
            'subscription_expires_at' => now()->addDay(),
            'permission_level' => 1,
        ]);
        $this->assertTrue($active->isPaid());
        $this->assertTrue($access->hasPaidEntitlement($active));

        $expired = $this->user([
            'subscription_plan' => 'weekly',
            'subscription_expires_at' => now()->subDay(),
            'permission_level' => 1,
        ]);
        $this->assertFalse($expired->isPaid());
        $this->assertFalse($access->hasPaidEntitlement($expired));

        $granted = $this->user([
            'subscription_plan' => null,
            'subscription_expires_at' => null,
            'permission_level' => 1,
        ]);
        $this->assertTrue($granted->isPaid());
        $this->assertTrue($access->hasPaidEntitlement($granted));
    }
}
