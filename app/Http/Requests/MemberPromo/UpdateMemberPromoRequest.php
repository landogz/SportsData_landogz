<?php

namespace App\Http\Requests\MemberPromo;

use Illuminate\Validation\Rule;

class UpdateMemberPromoRequest extends StoreMemberPromoRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = $this->baseRules();
        $rules['code'] = [
            'required',
            'string',
            'max:40',
            Rule::unique('member_promo_codes', 'code')->ignore($this->route('uuid'), 'uuid'),
        ];

        return $rules;
    }
}
