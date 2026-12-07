<?php

namespace Tests\Unit\Insidescore\Checkout;

use App\Repositories\Insidescore\Checkout\CheckoutOrderRepository;
use App\Services\Insidescore\Checkout\CheckoutPricingService;
use Mockery;
use Tests\TestCase;

class CheckoutPricingServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_basic_is_nine_without_membership(): void
    {
        $repo = Mockery::mock(CheckoutOrderRepository::class);
        $repo->shouldReceive('activeMembershipCodeForUser')->never();
        $svc = new CheckoutPricingService($repo);

        $quote = $svc->quote(null, 'basic', null);

        $this->assertSame(9.0, $quote['total']);
        $this->assertSame('basic', $quote['package_code']);
    }

    public function test_basic_member_rate_in_same_cart(): void
    {
        $repo = Mockery::mock(CheckoutOrderRepository::class);
        $svc = new CheckoutPricingService($repo);

        $quote = $svc->quote('member', 'basic', null);

        $this->assertEqualsWithDelta(14.0 + 7.0, $quote['total'], 0.001);
    }

    public function test_basic_vip_rate_in_same_cart(): void
    {
        $repo = Mockery::mock(CheckoutOrderRepository::class);
        $svc = new CheckoutPricingService($repo);

        $quote = $svc->quote('vip', 'basic', null);

        $this->assertEqualsWithDelta(25.0 + 5.0, $quote['total'], 0.001);
    }

    public function test_requires_at_least_one_item(): void
    {
        $repo = Mockery::mock(CheckoutOrderRepository::class);
        $svc = new CheckoutPricingService($repo);

        $this->expectException(\InvalidArgumentException::class);
        $svc->quote(null, null, null);
    }
}
