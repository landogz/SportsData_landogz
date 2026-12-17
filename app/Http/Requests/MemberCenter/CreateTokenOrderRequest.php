<?php

namespace App\Http\Requests\MemberCenter;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Opening a PayPal order for a token pack.
 *
 * Deliberately NOT BuyTokensRequest. That one demands an Accept.js nonce,
 * because a card purchase with no nonce has nothing to charge and must never
 * credit a pack. PayPal has no nonce at this stage - the member has not
 * approved anything yet, and the only thing being created is a pending order
 * worth nothing until capture.
 *
 * Sharing one request class between the two tenders meant every PayPal order
 * was rejected 422 for a missing card field. The rules differ because the
 * tenders differ, so the classes differ too.
 */
class CreateTokenOrderRequest extends FormRequest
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
