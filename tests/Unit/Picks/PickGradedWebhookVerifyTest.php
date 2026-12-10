<?php

namespace Tests\Unit\Picks;

use App\Services\Picks\PickGradedWebhook;
use Tests\TestCase;

/**
 * The signature check on inbound `pick.graded`.
 *
 * This is the whole of the authentication. Outbound events from the Experts
 * app carry no X-API-KEY — the signature is the only thing distinguishing a
 * real event from anyone who knows the URL. And their sender has a known
 * failure mode: send_graded_webhooks() looks the secret up by target_url, and
 * on a miss it used to deliver the event anyway with an empty signature.
 *
 * So "empty signature is refused" is not a formality here. It is the case
 * that actually occurs.
 */
class PickGradedWebhookVerifyTest extends TestCase
{
    private const SECRET = '0123456789abcdef0123456789abcdef0123456789abcdef0123456789abcdef';

    private const BODY = '{"event":"pick.graded","order_ref":"SD-1001","outcome_wl":"WIN"}';

    protected function setUp(): void
    {
        parent::setUp();
        config(['picks.storefront_signing_secret' => self::SECRET]);
    }

    private function hook(): PickGradedWebhook
    {
        return app(PickGradedWebhook::class);
    }

    /** The signature their sender produces, over these exact bytes. */
    private function sign(string $body, string $timestamp, string $secret = self::SECRET): string
    {
        return hash_hmac('sha256', $timestamp."\nPOST\n".$body, $secret);
    }

    public function test_a_correctly_signed_event_verifies(): void
    {
        $ts = (string) time();

        $this->assertTrue($this->hook()->verify(self::BODY, $this->sign(self::BODY, $ts), $ts));
    }

    // -----------------------------------------------------------------
    // The case their sender actually produces
    // -----------------------------------------------------------------

    public function test_an_empty_signature_is_refused(): void
    {
        $ts = (string) time();

        $this->assertFalse($this->hook()->verify(self::BODY, '', $ts));
        $this->assertFalse($this->hook()->verify(self::BODY, '   ', $ts));
        $this->assertFalse($this->hook()->verify(self::BODY, null, $ts));
    }

    /**
     * With no secret configured there is nothing to verify against, so
     * everything must fail — including, especially, an empty signature.
     * "No secret" must never collapse into "accept anything".
     */
    public function test_nothing_verifies_when_no_secret_is_configured(): void
    {
        config(['picks.storefront_signing_secret' => '']);
        $ts = (string) time();

        $this->assertFalse($this->hook()->verify(self::BODY, $this->sign(self::BODY, $ts), $ts));
        $this->assertFalse($this->hook()->verify(self::BODY, '', $ts));
    }

    // -----------------------------------------------------------------
    // Forgery
    // -----------------------------------------------------------------

    public function test_a_signature_from_another_secret_is_refused(): void
    {
        $ts = (string) time();
        $theirs = $this->sign(self::BODY, $ts, str_repeat('f', 64));

        $this->assertFalse($this->hook()->verify(self::BODY, $theirs, $ts));
    }

    public function test_a_tampered_body_is_refused(): void
    {
        $ts = (string) time();
        $signature = $this->sign(self::BODY, $ts);

        // The signature covers the exact bytes. Flipping WIN to LOSS after
        // signing — or the reverse, which is the one that moves money — must
        // not survive.
        $tampered = str_replace('WIN', 'LOSS', self::BODY);

        $this->assertNotSame(self::BODY, $tampered);
        $this->assertFalse($this->hook()->verify($tampered, $signature, $ts));
    }

    public function test_a_signature_cannot_be_replayed_onto_a_different_timestamp(): void
    {
        $ts = (string) time();
        $signature = $this->sign(self::BODY, $ts);

        $this->assertFalse($this->hook()->verify(self::BODY, $signature, (string) (time() - 60)));
    }

    public function test_garbage_is_refused(): void
    {
        $ts = (string) time();

        $this->assertFalse($this->hook()->verify(self::BODY, 'not-a-signature', $ts));
        $this->assertFalse($this->hook()->verify(self::BODY, str_repeat('z', 64), $ts));
    }

    // -----------------------------------------------------------------
    // The replay window
    // -----------------------------------------------------------------

    public function test_a_stale_event_is_refused(): void
    {
        // Their guard allows 300s; this mirrors it rather than inventing one.
        $old = (string) (time() - 301);

        $this->assertFalse($this->hook()->verify(self::BODY, $this->sign(self::BODY, $old), $old));
    }

    public function test_an_event_from_the_future_is_refused(): void
    {
        $ahead = (string) (time() + 301);

        $this->assertFalse($this->hook()->verify(self::BODY, $this->sign(self::BODY, $ahead), $ahead));
    }

    public function test_clock_drift_inside_the_window_is_tolerated(): void
    {
        // Two servers are never exactly in step. Refusing a 4-minute skew
        // would drop real events.
        foreach ([-299, -120, 120, 299] as $drift) {
            $ts = (string) (time() + $drift);

            $this->assertTrue(
                $this->hook()->verify(self::BODY, $this->sign(self::BODY, $ts), $ts),
                "A {$drift}s skew is inside the 300s window and should verify."
            );
        }
    }

    /** @dataProvider badTimestamps */
    public function test_a_malformed_timestamp_is_refused(?string $timestamp): void
    {
        $this->assertFalse($this->hook()->verify(self::BODY, $this->sign(self::BODY, '123'), $timestamp));
    }

    public static function badTimestamps(): array
    {
        return [
            'null' => [null],
            'empty' => [''],
            'words' => ['yesterday'],
            'negative' => ['-100'],
            'float' => ['1700000000.5'],
            'iso date' => ['2026-12-07T00:00:00Z'],
        ];
    }

    // -----------------------------------------------------------------
    // Shape
    // -----------------------------------------------------------------

    public function test_signature_case_and_padding_do_not_matter(): void
    {
        // Hex is hex. Refusing an uppercase signature would be a real
        // interoperability bug rather than a security property.
        $ts = (string) time();
        $signature = $this->sign(self::BODY, $ts);

        $this->assertTrue($this->hook()->verify(self::BODY, strtoupper($signature), $ts));
        $this->assertTrue($this->hook()->verify(self::BODY, '  '.$signature.'  ', $ts));
        $this->assertTrue($this->hook()->verify(self::BODY, $signature, ' '.$ts.' '));
    }

    public function test_an_empty_body_still_has_to_be_signed(): void
    {
        $ts = (string) time();

        $this->assertTrue($this->hook()->verify('', $this->sign('', $ts), $ts));
        $this->assertFalse($this->hook()->verify('', '', $ts));
    }
}
