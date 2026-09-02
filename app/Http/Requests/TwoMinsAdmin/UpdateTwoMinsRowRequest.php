<?php

namespace App\Http\Requests\TwoMinsAdmin;

class UpdateTwoMinsRowRequest extends TwoMinsAdminRequest
{
    public function rules(): array
    {
        return array_merge([
            'sport' => $this->sportRule(),
            'board' => $this->boardRule(),
            'status' => $this->statusRule(),
        ], $this->fieldRules());
    }
}
