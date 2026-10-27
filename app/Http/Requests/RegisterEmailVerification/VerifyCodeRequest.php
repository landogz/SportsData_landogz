<?php

namespace App\Http\Requests\RegisterEmailVerification;

class VerifyCodeRequest extends RegisterEmailVerificationRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:250'],
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Enter your email to continue.',
            'email.email' => 'Enter a valid email address.',
            'code.required' => 'Enter the 6-digit code from your email.',
            'code.regex' => 'Enter the 6-digit code from your email.',
        ];
    }
}
