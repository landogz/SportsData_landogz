<?php

namespace Tests\Feature\RomperAdminAccess;

use App\Models\User;
use Tests\TestCase;

class RomperAdminApiMemberForbiddenTest extends TestCase
{
    private function member(): User
    {
        $user = new User();
        $user->id = 2;
        $user->privilege = 'User';

        return $user;
    }

    private function admin(): User
    {
        $user = new User();
        $user->id = 1;
        $user->privilege = 'Admin';

        return $user;
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public function adminRoutes(): array
    {
        return [
            'marquee buzz' => ['GET', '/api/v1/romper-marquee/buzz'],
            'marquee buzz save' => ['PUT', '/api/v1/romper-marquee/buzz'],
            'marquee featured line' => ['GET', '/api/v1/romper-marquee/featured-line'],
            'marquee featured line save' => ['PUT', '/api/v1/romper-marquee/featured-line'],
            'marquee email recipients' => ['GET', '/api/v1/romper-marquee/email/recipients'],
            'marquee email send' => ['POST', '/api/v1/romper-marquee/email/send'],
            'lobby buzz' => ['GET', '/api/v1/romper-lobby/buzz'],
            'lobby buzz save' => ['PUT', '/api/v1/romper-lobby/buzz'],
            'lobby marquee' => ['GET', '/api/v1/romper-lobby/marquee'],
            'lobby marquee save' => ['PUT', '/api/v1/romper-lobby/marquee'],
            'lobby heroes' => ['GET', '/api/v1/romper-lobby/marquee/heroes'],
            'lobby heroes save' => ['PUT', '/api/v1/romper-lobby/marquee/heroes'],
            'lobby hero candidates' => ['GET', '/api/v1/romper-lobby/marquee/hero-candidates'],
            'lobby indications' => ['GET', '/api/v1/romper-lobby/marquee-indications'],
            'lobby indication create' => ['POST', '/api/v1/romper-lobby/marquee-indications'],
        ];
    }

    /**
     * @dataProvider adminRoutes
     */
    public function test_member_gets_403_on_romper_admin_apis(string $method, string $uri): void
    {
        $this->actingAs($this->member())
            ->json($method, $uri)
            ->assertForbidden()
            ->assertJsonPath('status', false);
    }

    public function test_guest_cannot_read_marquee_email_recipients(): void
    {
        $this->getJson('/api/v1/romper-marquee/email/recipients')
            ->assertUnauthorized();
    }

    public function test_public_risk_return_stays_open(): void
    {
        $this->getJson('/api/v1/romper-marquee/risk-return')
            ->assertOk();

        $this->actingAs($this->member())
            ->getJson('/api/v1/romper-marquee/risk-return')
            ->assertOk();
    }

    public function test_admin_is_not_blocked_from_marquee_buzz(): void
    {
        $this->actingAs($this->admin())
            ->getJson('/api/v1/romper-marquee/buzz')
            ->assertOk()
            ->assertJsonPath('status', true);
    }
}
