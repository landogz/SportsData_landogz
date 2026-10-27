<?php

namespace App\Http\Requests\EmailListPurge;

use Illuminate\Foundation\Http\FormRequest;

class PurgeEmailListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->privilege !== 'User';
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1', 'max:1000'],
            'ids.*' => ['integer', 'distinct', 'exists:email_list,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ids.required' => 'Select at least one bot email.',
            'ids.min' => 'Select at least one bot email.',
        ];
    }
}
