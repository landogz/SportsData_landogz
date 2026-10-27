<?php

namespace App\Http\Controllers\Api\RegisterEmailVerification;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterEmailVerification\RegisterAccountRequest;
use App\Http\Requests\RegisterEmailVerification\SendCodeRequest;
use App\Http\Requests\RegisterEmailVerification\VerifyCodeRequest;
use App\Services\RegisterEmailVerification\RegisterEmailVerificationService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use Throwable;

class RegisterEmailVerificationController extends Controller
{
    public function __construct(
        protected RegisterEmailVerificationService $service
    ) {
    }

    public function send(SendCodeRequest $request): JsonResponse
    {
        return $this->sendCode($request, false);
    }

    public function resend(SendCodeRequest $request): JsonResponse
    {
        return $this->sendCode($request, true);
    }

    public function verify(VerifyCodeRequest $request): JsonResponse
    {
        try {
            $data = $this->service->verify(
                (string) $request->input('email'),
                (string) $request->input('code')
            );
        } catch (InvalidArgumentException $e) {
            return $this->fail($e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return $this->fail('Unable to verify that code.', 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'Email verified. Continue creating your account.',
            'data' => $data,
        ]);
    }

    public function register(RegisterAccountRequest $request): JsonResponse
    {
        try {
            $data = $this->service->register([
                'name' => (string) $request->input('name'),
                'email' => (string) $request->input('email'),
                'password' => (string) $request->input('password'),
                'token' => (string) $request->input('token'),
                'ip_address' => $request->ip(),
                'redirect' => $request->input('redirect'),
            ]);
        } catch (InvalidArgumentException $e) {
            return $this->fail($e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return $this->fail('Unable to create the account.', 500);
        }

        $request->session()->flash('success', $data['message']);

        return response()->json([
            'status' => true,
            'message' => $data['message'],
            'data' => $data,
        ]);
    }

    private function sendCode(SendCodeRequest $request, bool $isResend): JsonResponse
    {
        try {
            $data = $this->service->send(
                (string) $request->input('email'),
                $request->ip(),
                $isResend
            );
        } catch (InvalidArgumentException $e) {
            return $this->fail($e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return $this->fail('Unable to send the code.', 500);
        }

        return response()->json([
            'status' => true,
            'message' => $isResend
                ? 'A new code was sent to your email.'
                : 'We sent a 6-digit code to your email.',
            'data' => $data,
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'errors' => [],
        ], $status);
    }
}
