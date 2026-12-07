<?php

namespace App\Services\Insidescore\Checkout;

use App\Models\InsidescoreRenewalEmailOptOut;
use InvalidArgumentException;

class RenewalNoticeOptOutService
{
    private const TTL_DAYS = 90;

    public function unsubscribeUrl(string $email): string
    {
        $email = $this->normalize($email);
        $expires = now()->addDays(self::TTL_DAYS)->timestamp;
        $query = http_build_query([
            'email' => $email,
            'expires' => $expires,
            'token' => $this->token($email, $expires),
        ]);

        return url('/insidescore/renewal-unsubscribe?'.$query);
    }

    public function assertToken(?string $email, $expires, ?string $token): string
    {
        $email = $this->normalize((string) $email);
        $expires = (int) $expires;
        $token = trim((string) $token);

        if ($email === '' || $expires < 1 || $token === '') {
            throw new InvalidArgumentException('This unsubscribe link is not valid.');
        }
        if ($expires < time()) {
            throw new InvalidArgumentException('This unsubscribe link has expired.');
        }
        if (! hash_equals($this->token($email, $expires), $token)) {
            throw new InvalidArgumentException('This unsubscribe link is not valid.');
        }

        return $email;
    }

    /**
     * @return array{email: string, already: bool}
     */
    public function optOut(string $email, $expires, string $token): array
    {
        $email = $this->assertToken($email, $expires, $token);
        $existing = InsidescoreRenewalEmailOptOut::query()->where('email', $email)->first();
        if ($existing) {
            return ['email' => $email, 'already' => true];
        }

        InsidescoreRenewalEmailOptOut::query()->create([
            'email' => $email,
            'opted_out_at' => now(),
        ]);

        return ['email' => $email, 'already' => false];
    }

    public function isOptedOut(string $email): bool
    {
        return InsidescoreRenewalEmailOptOut::query()
            ->where('email', $this->normalize($email))
            ->exists();
    }

    /**
     * @return array<int, string>
     */
    public function optedOutEmails(): array
    {
        return InsidescoreRenewalEmailOptOut::query()->pluck('email')->all();
    }

    private function token(string $email, int $expires): string
    {
        return hash_hmac('sha256', 'isc-renewal|'.$email.'|'.$expires, (string) config('app.key'));
    }

    private function normalize(string $email): string
    {
        return strtolower(trim($email));
    }
}
