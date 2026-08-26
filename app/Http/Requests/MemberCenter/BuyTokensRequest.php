<?php

namespace App\Http\Requests\MemberCenter;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BuyTokensRequest extends FormRequest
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
        $codes = collect(config('member_center.token_packs', []))->pluck('code')->filter()->all();

        return [
            'pack' => ['required', 'string', Rule::in($codes)],
        ];
    }
}
