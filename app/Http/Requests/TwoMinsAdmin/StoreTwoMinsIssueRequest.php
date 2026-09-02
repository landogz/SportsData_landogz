<?php

namespace App\Http\Requests\TwoMinsAdmin;

class StoreTwoMinsIssueRequest extends TwoMinsAdminRequest
{
    public function rules(): array
    {
        return [
            'sport' => $this->sportRule(),
            'board' => $this->boardRule(),
            'row_id' => ['nullable', 'integer'],
            'team_id' => ['nullable', 'integer', 'exists:teams,id'],
            'section' => ['nullable', 'string', 'max:32'],
            'issue_date' => ['nullable', 'date'],
            'description' => ['required', 'string', 'max:2000'],
            'display_change' => ['nullable', 'boolean'],
        ];
    }
}
