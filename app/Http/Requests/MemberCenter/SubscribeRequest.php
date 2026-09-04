<?php

namespace App\Http\Requests\MemberCenter;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubscribeRequest extends FormRequest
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
        $codes = array_keys(config('member_center.plans', []));

        return [
            'plan' => ['required', 'string', Rule::in($codes)],
            'sport' => ['nullable', 'string', Rule::in(array_keys(config('member_access.sports', [])))],
        ];
    }
}
