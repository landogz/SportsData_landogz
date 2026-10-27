<?php

namespace App\Services\RegisterEmailVerification;

use App\Mail\RegisterEmailVerification\RegisterVerificationCodeMail;
use App\Models\EmailList;
use App\Models\RegisterEmailVerification\RegisterEmailVerification;
use App\Models\User;
use App\Repositories\RegisterEmailVerification\RegisterEmailVerificationRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

class RegisterEmailVerificationService
{
    public const CODE_TTL_MINUTES = 10;

    public const RESEND_COOLDOWN_SECONDS = 45;

    public const MAX_VERIFY_ATTEMPTS = 5;

    public const MAX_SENDS_PER_WINDOW = 8;

    public const SEND_WINDOW_MINUTES = 10;

    public function __construct(
        protected RegisterEmailVerificationRepository $repository
    ) {
    }

    public function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    /**
     * @return array{email:string,expires_in:int,resend_in:int}
     */
    public function send(string $email, ?string $ip, bool $isResend = false): array
    {
        $email = $this->normalizeEmail($email);
        $this->assertEmailAvailable($email);

        $open = $this->repository->findOpenByEmail($email);
        if ($isResend) {
            $this->assertResendAllowed($open);
        }

        $this->assertSendWindow($email);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->repository->replaceOpenForEmail($email, [
            'email' => $email,
            'code_hash' => Hash::make($code),
            'token' => null,
            'expires_at' => now()->addMinutes(self::CODE_TTL_MINUTES),
            'verified_at' => null,
            'consumed_at' => null,
            'attempts' => 0,
            'ip_address' => $ip,
        ]);

        try {
            Mail::to($email)->send(new RegisterVerificationCodeMail($code));
        } catch (Throwable $e) {
            report($e);

            throw new InvalidArgumentException('We could not send the code. Try again in a moment.');
        }

        return [
            'email' => $email,
            'expires_in' => self::CODE_TTL_MINUTES * 60,
            'resend_in' => self::RESEND_COOLDOWN_SECONDS,
        ];
    }

    /**
     * @return array{email:string,token:string}
     */
    public function verify(string $email, string $code): array
    {
        $email = $this->normalizeEmail($email);
        $code = trim($code);
        $row = $this->repository->findOpenByEmail($email);

        if (! $row || $row->consumed_at || ! $row->code_hash || $row->expires_at->isPast()) {
            throw new InvalidArgumentException('That code is invalid or has expired. Request a new one.');
        }

        if ((int) $row->attempts >= self::MAX_VERIFY_ATTEMPTS) {
            throw new InvalidArgumentException('Too many attempts. Request a new code.');
        }

        if (! Hash::check($code, $row->code_hash)) {
            $this->repository->incrementAttempts($row);

            throw new InvalidArgumentException('That code does not match. Try again.');
        }

        $token = (string) Str::uuid();
        $this->repository->markVerified($row, $token);

        return [
            'email' => $email,
            'token' => $token,
        ];
    }

    /**
     * @param  array{name:string,email:string,password:string,token:string,ip_address?:string|null,redirect?:string|null}  $input
     * @return array{message:string,redirect:string}
     */
    public function register(array $input): array
    {
        $email = $this->normalizeEmail((string) ($input['email'] ?? ''));
        $token = trim((string) ($input['token'] ?? ''));
        $name = trim((string) ($input['name'] ?? ''));
        $password = (string) ($input['password'] ?? '');

        if ($email === '' || $token === '' || $name === '' || $password === '') {
            throw new InvalidArgumentException('Verify your email before creating the account.');
        }

        $row = $this->repository->findVerifiedByEmailAndToken($email, $token);
        if (! $row || $row->expires_at->isPast()) {
            throw new InvalidArgumentException('Verify your email before creating the account.');
        }

        $this->assertEmailAvailable($email);

        DB::transaction(function () use ($name, $email, $password, $input, $row): void {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'privilege' => 'User',
                'ip_address' => $input['ip_address'] ?? null,
            ]);

            $user->forceFill([
                'email_verified_at' => now(),
            ])->save();

            EmailList::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'ip_address' => $input['ip_address'] ?? null,
                ]
            );

            $this->repository->markConsumed($row);
        });

        return [
            'message' => 'Account created. Please log in.',
            'redirect' => $this->loginRedirect($input['redirect'] ?? null),
        ];
    }

    public function loginRedirect(?string $redirect): string
    {
        $url = route('login');
        $redirect = trim((string) $redirect);
        if ($redirect !== '') {
            $url .= '?redirect='.urlencode($redirect);
        }

        return $url;
    }

    private function assertEmailAvailable(string $email): void
    {
        if (User::query()->where('email', $email)->exists()) {
            throw new InvalidArgumentException('That email is already registered. Please log in.');
        }
    }

    private function assertResendAllowed(?RegisterEmailVerification $row): void
    {
        if (! $row) {
            return;
        }

        if ($row->updated_at && $row->updated_at->gt(now()->subSeconds(self::RESEND_COOLDOWN_SECONDS))) {
            $wait = max(1, self::RESEND_COOLDOWN_SECONDS - $row->updated_at->diffInSeconds(now()));

            throw new InvalidArgumentException('Please wait '.$wait.' seconds before requesting another code.');
        }
    }

    private function assertSendWindow(string $email): void
    {
        $key = 'register_email_send:'.$email;
        $count = (int) Cache::get($key, 0);
        if ($count >= self::MAX_SENDS_PER_WINDOW) {
            throw new InvalidArgumentException('Too many codes sent. Try again in a few minutes.');
        }

        if ($count === 0) {
            Cache::put($key, 1, now()->addMinutes(self::SEND_WINDOW_MINUTES));

            return;
        }

        Cache::put($key, $count + 1, now()->addMinutes(self::SEND_WINDOW_MINUTES));
    }
}
