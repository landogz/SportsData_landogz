<?php

namespace Tests\Unit\Insidescore\Checkout;

use App\Services\Insidescore\Checkout\CheckoutPricingService;
use App\Services\Insidescore\Checkout\CheckoutService;
use App\Services\Insidescore\Checkout\PayPalClient;
use App\Repositories\Insidescore\Checkout\CheckoutOrderRepository;
use App\Services\InmateAccounts\InmateAccountRenewalService;
use Mockery;
use Tests\TestCase;

class CheckoutServiceMaskTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_mask_inmate_keeps_last_three(): void
    {
        $svc = new CheckoutService(
            Mockery::mock(CheckoutPricingService::class),
            Mockery::mock(CheckoutOrderRepository::class),
            Mockery::mock(PayPalClient::class),
            Mockery::mock(InmateAccountRenewalService::class)
        );

        $this->assertSame('*****815', $svc->maskInmate('12345815'));
    }
}
