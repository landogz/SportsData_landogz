<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkUsersRequest extends FormRequest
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
        $action = (string) $this->input('action');

        $rules = [
            'ids' => ['required', 'array', 'min:1', 'max:250'],
            'ids.*' => ['integer', 'distinct', 'exists:users,id'],
            'action' => ['required', 'string', Rule::in(['delete', 'set_privilege'])],
        ];

        if ($action === 'set_privilege') {
            $rules['privilege'] = ['required', 'string', Rule::in(['User', 'Admin'])];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ids.required' => 'Select at least one account.',
            'ids.min' => 'Select at least one account.',
            'privilege.required' => 'Choose Admin or User privilege.',
        ];
    }
}
