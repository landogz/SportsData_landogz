<?php

namespace Tests\Unit\Insidescore\Checkout;

use App\Services\Insidescore\Checkout\RenewalNoticeOptOutService;
use Tests\TestCase;

class RenewalNoticeOptOutServiceTest extends TestCase
{
    public function test_unsubscribe_url_contains_signed_params(): void
    {
        $svc = new RenewalNoticeOptOutService();
        $url = $svc->unsubscribeUrl('Jose@Example.com');

        $this->assertStringContainsString('/insidescore/renewal-unsubscribe?', $url);
        $this->assertStringContainsString('email=jose%40example.com', $url);
        $this->assertStringContainsString('token=', $url);
        $this->assertStringContainsString('expires=', $url);
    }

    public function test_assert_token_rejects_bad_token(): void
    {
        $svc = new RenewalNoticeOptOutService();
        $this->expectException(\InvalidArgumentException::class);
        $svc->assertToken('a@b.com', time() + 1000, 'not-a-real-token');
    }
}
