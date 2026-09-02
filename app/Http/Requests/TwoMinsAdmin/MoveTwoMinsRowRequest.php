<?php

namespace App\Http\Requests\TwoMinsAdmin;

class MoveTwoMinsRowRequest extends TwoMinsAdminRequest
{
    public function rules(): array
    {
        return [
            'sport' => $this->sportRule(),
            'board' => $this->boardRule(),
            'section' => $this->sectionRule(),
        ];
    }
}
