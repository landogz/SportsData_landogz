<?php

namespace Tests\Feature\Tokens;

use App\Models\MemberOrder;
use App\Models\Tokens\TokenLedgerEntry;
use App\Repositories\MemberCenter\MemberCenterRepository;
use App\Services\Payments\AuthorizeNetGateway;
use App\Services\Payments\PayPalClient;
use App\Services\Tokens\TokenLedgerService;
use App\Services\Tokens\TokenPurchaseService;
use App\Support\Tokens\TokenColour;
use InvalidArgumentException;
use Mockery;
use RuntimeException;

/**
 * Buying tokens with PayPal.
 *
 * The browser supplies the PayPal order id, so it can supply an old one, a
 * cheap one, or the same one twice. Every test here is about one of those.
 */
class TokenPayPalPurchaseTest extends TokensDatabaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.paypal.client_id' => 'test-client-id',
            'services.paypal.secret' => 'test-secret',
            'member_center.token_packs' => [
                ['code' => 'tok_25', 'name' => 'Starter Pack', 'tokens' => 25, 'bonus' => 0, 'price' => 25],
                ['code' => 'tok_60', 'name' => 'Value Pack', 'tokens' => 50, 'bonus' => 10, 'price' => 50],
            ],
        ]);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** @var array<string, mixed>|null */
    private ?array $lastOrder = null;

    /**
     * A PayPal capture body for the given dollar amount.
     *
     * @return array<string, mixed>
     */
    private function captureBody(string $value, string $status = 'COMPLETED', string $currency = 'USD'): array
    {
        return [
            'id' => 'PPORDER1',
            'status' => $status,
            'purchase_units' => [[
                'payments' => [
                    'captures' => [[
                        'id' => 'CAPTURE123',
                        'amount' => ['value' => $value, 'currency_code' => $currency],
                    ]],
                ],
            ]],
        ];
    }

    private function service(?PayPalClient $paypal = null): TokenPurchaseService
    {
        $repository = Mockery::mock(MemberCenterRepository::class);
        $repository->shouldReceive('createOrder')->andReturnUsing(function (array $data) {
            $this->lastOrder = $data;

            return (new MemberOrder())->forceFill($data + ['id' => 9100]);
        });

        return new TokenPurchaseService(
            Mockery::mock(AuthorizeNetGateway::class),
            app(TokenLedgerService::class),
            $repository,
            $paypal ?? Mockery::mock(PayPalClient::class)
        );
    }

    public function test_a_completed_capture_credits_green_and_yellow(): void
    {
        $user = $this->member();

        $paypal = Mockery::mock(PayPalClient::class);
        $paypal->shouldReceive('captureOrder')->once()->with('PPORDER1')
            ->andReturn($this->captureBody('50.00'));

        $out = $this->service($paypal)->completePayPal($user, 'tok_60', 'PPORDER1');

        $this->assertSame(['green' => 50, 'yellow' => 10], $out['credited']);

        $balances = app(TokenLedgerService::class)->balances($user->fresh());
        $this->assertSame(50, $balances[TokenColour::GREEN]);
        $this->assertSame(10, $balances[TokenColour::YELLOW]);
    }

    public function test_the_same_paypal_order_cannot_be_credited_twice(): void
    {
        $user = $this->member();

        $paypal = Mockery::mock(PayPalClient::class);
        $paypal->shouldReceive('captureOrder')->andReturn($this->captureBody('50.00'));

        $service = $this->service($paypal);
        $service->completePayPal($user, 'tok_60', 'PPORDER1');

        // Replaying the capture call must not mint a second pack.
        $this->expectException(RuntimeException::class);

        try {
            $service->completePayPal($user->fresh(), 'tok_60', 'PPORDER1');
        } finally {
            $balances = app(TokenLedgerService::class)->balances($user->fresh());
            $this->assertSame(50, $balances[TokenColour::GREEN], 'Green was credited twice.');
            $this->assertSame(10, $balances[TokenColour::YELLOW], 'Yellow was credited twice.');
        }
    }

    public function test_paying_for_a_cheap_pack_cannot_buy_a_dear_one(): void
    {
        $user = $this->member();

        // Approved $25, then asks to be credited the $50 pack.
        $paypal = Mockery::mock(PayPalClient::class);
        $paypal->shouldReceive('captureOrder')->andReturn($this->captureBody('25.00'));

        try {
            $this->service($paypal)->completePayPal($user, 'tok_60', 'PPORDER1');
            $this->fail('A mismatched amount was accepted.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('did not match', $e->getMessage());
        }

        $this->assertSame(0, app(TokenLedgerService::class)->balances($user->fresh())[TokenColour::GREEN]);
        $this->assertSame(0, TokenLedgerEntry::where('user_id', $user->id)->count());
    }

    public function test_a_capture_that_did_not_complete_credits_nothing(): void
    {
        $user = $this->member();

        $paypal = Mockery::mock(PayPalClient::class);
        $paypal->shouldReceive('captureOrder')->andReturn($this->captureBody('50.00', 'PENDING'));

        $this->expectException(RuntimeException::class);

        try {
            $this->service($paypal)->completePayPal($user, 'tok_60', 'PPORDER1');
        } finally {
            $this->assertSame(0, TokenLedgerEntry::where('user_id', $user->id)->count());
        }
    }

    public function test_a_foreign_currency_is_refused(): void
    {
        $user = $this->member();

        $paypal = Mockery::mock(PayPalClient::class);
        $paypal->shouldReceive('captureOrder')->andReturn($this->captureBody('50.00', 'COMPLETED', 'EUR'));

        // 50 EUR is not 50 USD, however equal the digits look.
        $this->expectException(RuntimeException::class);

        try {
            $this->service($paypal)->completePayPal($user, 'tok_60', 'PPORDER1');
        } finally {
            $this->assertSame(0, TokenLedgerEntry::where('user_id', $user->id)->count());
        }
    }

    public function test_an_unknown_pack_is_refused_before_any_capture(): void
    {
        $user = $this->member();

        $paypal = Mockery::mock(PayPalClient::class);
        $paypal->shouldNotReceive('captureOrder');

        $this->expectException(InvalidArgumentException::class);

        $this->service($paypal)->completePayPal($user, 'tok_made_up', 'PPORDER1');
    }

    public function test_paypal_off_refuses_rather_than_granting(): void
    {
        config(['services.paypal.client_id' => null, 'services.paypal.secret' => null]);

        $user = $this->member();

        $paypal = Mockery::mock(PayPalClient::class);
        $paypal->shouldNotReceive('captureOrder');

        $this->expectException(RuntimeException::class);

        try {
            $this->service($paypal)->completePayPal($user, 'tok_60', 'PPORDER1');
        } finally {
            $this->assertSame(0, TokenLedgerEntry::where('user_id', $user->id)->count());
        }
    }

    public function test_beginning_an_order_sends_our_price_and_credits_nothing(): void
    {
        $user = $this->member();

        $paypal = Mockery::mock(PayPalClient::class);
        $paypal->shouldReceive('createOrder')
            ->once()
            // The price PayPal is told must be ours, not anything a caller passed.
            ->with('50.00', 'USD', Mockery::type('string'), Mockery::type('string'), Mockery::type('string'))
            ->andReturn(['id' => 'PPORDER9']);

        $out = $this->service($paypal)->beginPayPal($user, 'tok_60');

        $this->assertSame('PPORDER9', $out['paypal_order_id']);
        $this->assertSame(5000, $out['amount_cents']);
        $this->assertSame(0, TokenLedgerEntry::where('user_id', $user->id)->count());
    }

    public function test_the_ledger_records_paypal_as_the_source(): void
    {
        $user = $this->member();

        $paypal = Mockery::mock(PayPalClient::class);
        $paypal->shouldReceive('captureOrder')->andReturn($this->captureBody('25.00'));

        $this->service($paypal)->completePayPal($user, 'tok_25', 'PPORDER1');

        $entry = TokenLedgerEntry::where('user_id', $user->id)->firstOrFail();

        $this->assertSame('PP-PPORDER1', $entry->ref);
        $this->assertSame(TokenLedgerService::REASON_ACQUIRE, $entry->reason);
        $this->assertSame('paypal', data_get($entry->meta, 'gateway'));
        $this->assertSame('paypal', data_get($this->lastOrder, 'meta.gateway'));
        $this->assertSame('CAPTURE123', data_get($this->lastOrder, 'meta.transaction_id'));
    }
}
