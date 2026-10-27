<?php

namespace App\Http\Requests\RegisterEmailVerification;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class RegisterEmailVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => $validator->errors()->first() ?: 'Validation failed.',
            'errors' => $validator->errors()->toArray(),
        ], 422));
    }
}
