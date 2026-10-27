<?php

namespace App\Http\Requests\RegisterEmailVerification;

class RegisterAccountRequest extends RegisterEmailVerificationRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:250'],
            'email' => ['required', 'email', 'max:250', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'token' => ['required', 'string', 'uuid'],
            'redirect' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'That email is already registered. Please log in.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'token.required' => 'Verify your email before creating the account.',
            'token.uuid' => 'Verify your email before creating the account.',
        ];
    }
}
