<?php

namespace App\Http\Requests\EmailListUnsubscribe;

use Illuminate\Foundation\Http\FormRequest;

class UnsubscribeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:250'],
            'expires' => ['required', 'integer'],
            'token' => ['required', 'string', 'size:64'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'This unsubscribe link is not valid.',
            'email.email' => 'This unsubscribe link is not valid.',
            'expires.required' => 'This unsubscribe link is not valid.',
            'token.required' => 'This unsubscribe link is not valid.',
            'token.size' => 'This unsubscribe link is not valid.',
        ];
    }
}
