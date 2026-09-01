<?php

namespace App\Http\Requests\TwoMinsAdmin;

class UpdateTwoMinsPanelRequest extends TwoMinsAdminRequest
{
    public function rules(): array
    {
        return [
            'sport' => $this->sportRule(),
            'day' => $this->dayRule(),
            'win' => ['required', 'integer', 'min:0', 'max:999'],
            'loss' => ['required', 'integer', 'min:0', 'max:999'],
            // Profit is a dollar swing and can be negative.
            'profit' => ['required', 'integer', 'min:-1000000', 'max:1000000'],
        ];
    }
}
