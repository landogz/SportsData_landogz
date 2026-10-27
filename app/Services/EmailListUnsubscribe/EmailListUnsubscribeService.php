<?php

namespace App\Services\EmailListUnsubscribe;

use App\Repositories\EmailListUnsubscribe\EmailListUnsubscribeRepository;
use InvalidArgumentException;

class EmailListUnsubscribeService
{
    private const TTL_DAYS = 90;

    public function __construct(
        private EmailListUnsubscribeRepository $repository
    ) {}

    public function inboxUrl(string $email): string
    {
        $email = $this->normalizeEmail($email);
        $expires = now()->addDays(self::TTL_DAYS)->timestamp;
        $query = http_build_query([
            'email' => $email,
            'expires' => $expires,
            'token' => $this->token($email, $expires),
        ]);

        return $this->inboxRoot().'/email/unsubscribe?'.$query;
    }

    public function inject(string $html, string $url): string
    {
        $safe = htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $replaced = preg_replace(
            '/(<a class="rme-unsub"[^>]*href=")([^"]*)(")/',
            '$1'.$safe.'$3',
            $html,
            1
        );

        return is_string($replaced) ? $replaced : $html;
    }

    /**
     * @return array<string, string>
     */
    public function mailHeaders(string $url): array
    {
        return [
            'List-Unsubscribe' => '<'.$url.'>',
            'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
        ];
    }

    public function assertToken(?string $email, $expires, ?string $token): string
    {
        $email = $this->normalizeEmail((string) $email);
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
     * @return array{email: string, removed: bool, already: bool}
     */
    public function unsubscribe(string $email, $expires, string $token): array
    {
        $email = $this->assertToken($email, $expires, $token);
        $removed = $this->repository->deleteByEmail($email);

        return [
            'email' => $email,
            'removed' => $removed,
            'already' => ! $removed,
        ];
    }

    public function isOnList(string $email): bool
    {
        return $this->repository->findByEmail($this->normalizeEmail($email)) !== null;
    }

    private function token(string $email, int $expires): string
    {
        return hash_hmac('sha256', $email.'|'.$expires, (string) config('app.key'));
    }

    private function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    private function inboxRoot(): string
    {
        return 'https://sportsdata.com';
    }
}
