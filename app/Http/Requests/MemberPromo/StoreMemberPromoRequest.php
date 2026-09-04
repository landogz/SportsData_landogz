<?php

namespace App\Http\Requests\MemberPromo;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMemberPromoRequest extends FormRequest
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
        return $this->baseRules();
    }

    /**
     * @return array<string, mixed>
     */
    protected function baseRules(): array
    {
        return [
            'code' => ['required', 'string', 'max:40', 'unique:member_promo_codes,code'],
            'label' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'benefit_type' => ['required', Rule::in(['subscription', 'tokens', 'both'])],
            'plan_code' => ['nullable', 'string', Rule::in(array_keys(config('member_center.plans', [])))],
            'grant_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'tokens_bonus' => ['nullable', 'integer', 'min:0'],
            'entitled_sport' => ['nullable', 'string', Rule::in(array_keys(config('member_access.sports', [])))],
            'is_active' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'daily_start_time' => ['nullable', 'date_format:H:i'],
            'daily_end_time' => ['nullable', 'date_format:H:i'],
            'days_of_week' => ['nullable', 'array'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'max_redemptions_total' => ['nullable', 'integer', 'min:1'],
            'max_redemptions_per_user' => ['nullable', 'integer', 'min:1'],
            'new_users_only' => ['nullable', 'boolean'],
        ];
    }
}
