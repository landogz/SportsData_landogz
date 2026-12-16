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
            // From Accept.js. The card itself never reaches us - only this
            // single-use token does - but without it there is nothing to
            // charge, and a pack must not be granted unpaid.
            'data_descriptor' => ['required', 'string', 'max:128'],
            'data_value' => ['required', 'string', 'max:4096'],
        ];
    }
}
