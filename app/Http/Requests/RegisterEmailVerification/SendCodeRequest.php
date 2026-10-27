<?php

namespace App\Http\Requests\RegisterEmailVerification;

class SendCodeRequest extends RegisterEmailVerificationRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:250'],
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
        ];
    }
}
