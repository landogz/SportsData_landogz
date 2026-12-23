<?php

namespace Tests\Feature\Picks;

use App\Models\Picks\PicksOrder;
use App\Models\User;
use App\Services\Payments\AuthorizeNetGateway;
use App\Services\Picks\CheckoutService;
use App\Services\Picks\PriceAuthority;
use App\Services\Picks\StorefrontCatalogueService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Mockery;

/**
 * capper_basis_cents on record_purchase: the cash-and-green part of a sale.
 *
 * The Experts app pays cappers from it, so these read the signed body as it
 * leaves this app. Absent means "split unknown"; zero means "no money came
 * in". The two must not be confused.
 */
class CapperBasisReportingTest extends PicksDatabaseTestCase
{
    private string $secret;

    protected function setUp(): void
    {
        parent::setUp();

        $this->secret = str_repeat('a', 64);

        config([
            'picks.purchase_api_active' => true,
            'picks.token_checkout_active' => true,
            'picks.sdxperts_api_base' => 'https://experts.test',
            'picks.storefront_signing_secret' => $this->secret,
        ]);

        Http::fake(['*record_purchase*' => Http::response(['status' => true, 'message' => 'Purchase recorded.'])]);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function prices(): PriceAuthority
    {
        $prices = Mockery::mock(PriceAuthority::class);
        $prices->shouldReceive('resolve')->andReturn([
            'ok' => true,
            'amount_cents' => 2500,
            'reason' => null,
            'pick' => ['line' => 'Lakers -3.5', 'ecapper_id' => 'biglou', 'sport' => 'NBA'],
        ]);
        $prices->shouldReceive('reconcile')->andReturnNull();

        return $prices;
    }

    private function buy(int $green = 0, int $yellow = 0, int $blue = 0): void
    {
        $gateway = Mockery::mock(AuthorizeNetGateway::class);
        $gateway->shouldReceive('isReady')->andReturn(true);
        $gateway->shouldReceive('charge')->andReturn([
            'ok' => true,
            'status' => 'approved',
            'transaction_id' => 'txn-1',
            'auth_code' => 'ABC123',
            'response_code' => '1',
            'message' => 'Approved',
            'card_last4' => '1111',
            'card_brand' => 'Visa',
        ]);

        $member = User::query()->create([
            'name' => 'Buyer',
            'email' => 'buyer@example.test',
            'tokens_purchased' => $green,
            'tokens_bonus' => $yellow,
            'tokens_makeup' => $blue,
        ]);

        $service = new CheckoutService($this->prices(), $gateway, app(StorefrontCatalogueService::class));

        $result = $service->checkout(
            [['pick_id' => 1, 'purchase_type' => 'PREPAID']],
            'm-'.$member->id,
            $member->id,
            'COMMON.ACCEPT.INAPP.PAYMENT',
            'tok_1',
            'card',
            $green + $yellow + $blue > 0
        );

        $this->assertTrue($result['ok'], $result['message']);
    }

    /** The one body sent, after checking the signature covers those bytes. */
    private function sentBody(): array
    {
        $sent = Http::recorded(fn (Request $r) => str_contains($r->url(), 'record_purchase'));
        $this->assertCount(1, $sent);

        $request = $sent->first()[0];
        $expected = hash_hmac(
            'sha256',
            $request->header('X-SD-TIMESTAMP')[0]."\nPOST\n".$request->body(),
            $this->secret
        );
        $this->assertSame($expected, $request->header('X-SD-SIGNATURE')[0]);

        return json_decode($request->body(), true);
    }

    private function order(array $funding): PicksOrder
    {
        return PicksOrder::create(array_merge([
            'order_ref' => 'SD-1',
            'cart_ref' => 'CART-1',
            'member_ref' => 'm-1',
            'pick_id' => 1700,
            'purchase_type' => 'PREPAID',
            'status' => PicksOrder::STATUS_CAPTURED,
            'amount_cents' => 2500,
            'currency' => 'USD',
            'gateway' => 'authorizenet',
            'channel' => 'card',
            'meta' => ['sale' => ['reported' => false]],
        ], $funding));
    }

    private function resend(): void
    {
        $admin = new User();
        $admin->id = 1;
        $admin->privilege = 'Admin';

        $this->actingAs($admin)->postJson('/api/v1/picks-sales/SD-1/report')->assertStatus(200);
    }

    public function test_an_all_cash_order_reports_the_full_price(): void
    {
        $this->buy();

        $this->assertSame(2500, $this->sentBody()['capper_basis_cents']);
    }

    public function test_a_mixed_order_reports_cash_and_green_only(): void
    {
        // $10 green, $5 yellow, $5 blue, $5 on the card.
        $this->buy(10, 5, 5);

        $this->assertSame(1500, $this->sentBody()['capper_basis_cents']);
    }

    public function test_an_all_blue_order_reports_zero(): void
    {
        $this->buy(0, 0, 25);

        $body = $this->sentBody();
        $this->assertArrayHasKey('capper_basis_cents', $body);
        $this->assertSame(0, $body['capper_basis_cents']);
    }

    public function test_a_resend_from_the_ledger_carries_it(): void
    {
        $this->order(['cash_cents' => 500, 'tokens_green' => 10, 'tokens_blue' => 10]);

        $this->resend();

        $this->assertSame(1500, $this->sentBody()['capper_basis_cents']);
    }

    public function test_a_resend_with_no_recorded_split_omits_it(): void
    {
        $this->order([]);

        $this->resend();

        $this->assertArrayNotHasKey('capper_basis_cents', $this->sentBody());
    }

    public function test_the_legacy_route_omits_it_and_ignores_the_browsers(): void
    {
        config(['picks.allow_unpaid_record' => true]);
        $this->app->instance(PriceAuthority::class, $this->prices());

        $member = new User();
        $member->id = 2;

        $this->actingAs($member)->postJson('/api/v1/picks/record-purchase', [
            'pick_id' => 1,
            'purchase_type' => 'PREPAID',
            'capper_basis_cents' => 2500,
        ])->assertStatus(201);

        $this->assertArrayNotHasKey('capper_basis_cents', $this->sentBody());
    }

    public function test_local_mode_stores_it(): void
    {
        config(['picks.purchase_api_active' => false]);
        Storage::fake('local');

        $this->buy(10);

        $files = Storage::disk('local')->files('fixtures/picks/purchases');
        $this->assertCount(1, $files);
        $this->assertSame(2500, json_decode(Storage::disk('local')->get($files[0]), true)['capper_basis_cents']);
        Http::assertNothingSent();
    }
}
