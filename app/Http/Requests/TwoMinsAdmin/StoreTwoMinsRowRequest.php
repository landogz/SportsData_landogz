<?php

namespace App\Http\Requests\TwoMinsAdmin;

class StoreTwoMinsRowRequest extends TwoMinsAdminRequest
{
    public function rules(): array
    {
        return array_merge([
            'sport' => $this->sportRule(),
            'board' => $this->boardRule(),
            'day' => $this->dayRule(),
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'category' => $this->sectionRule(),
            'status' => $this->statusRule(),
            'hidden' => ['nullable', 'boolean'],
        ], $this->fieldRules());
    }
}
