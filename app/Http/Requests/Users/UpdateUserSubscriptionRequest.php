<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserSubscriptionRequest extends FormRequest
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
        $planCodes = array_keys(config('member_center.plans', []));
        $planCodes[] = '';
        $planCodes[] = null;

        return [
            'plan_code' => ['nullable', 'string', Rule::in(array_filter($planCodes))],
            'subscription_expires_at' => ['nullable', 'date'],
            'permission_level' => ['nullable', 'integer', 'in:0,1'],
            'entitled_sport' => ['nullable', 'string', Rule::in(array_keys(config('member_access.sports', [])))],
            'action' => ['nullable', 'string', Rule::in(['grant', 'revoke', 'extend'])],
            'extend_days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ];
    }
}
