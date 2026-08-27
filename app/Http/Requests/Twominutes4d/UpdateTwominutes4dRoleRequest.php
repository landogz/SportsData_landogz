<?php

namespace App\Http\Requests\Twominutes4d;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTwominutes4dRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'role' => 'nullable|string|max:255',
        ];
    }
}
