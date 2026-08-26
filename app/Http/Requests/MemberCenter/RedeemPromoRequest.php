<?php

namespace App\Http\Requests\MemberCenter;

use Illuminate\Foundation\Http\FormRequest;

class RedeemPromoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:40'],
        ];
    }
}
