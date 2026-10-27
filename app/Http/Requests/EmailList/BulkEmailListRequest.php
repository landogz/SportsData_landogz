<?php

namespace App\Http\Requests\EmailList;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkEmailListRequest extends FormRequest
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
            'ids' => ['required', 'array', 'min:1', 'max:250'],
            'ids.*' => ['integer', 'distinct', 'exists:email_list,id'],
            'action' => ['required', 'string', Rule::in(['delete'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ids.required' => 'Select at least one recipient.',
            'ids.min' => 'Select at least one recipient.',
        ];
    }
}
