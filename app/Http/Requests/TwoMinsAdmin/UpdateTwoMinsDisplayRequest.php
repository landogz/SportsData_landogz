<?php

namespace App\Http\Requests\TwoMinsAdmin;

/**
 * Hide and Ghost travel together but mean different things: hidden drops the row
 * from the public board, Ghost only swaps the logo. Both are optional so either
 * can be toggled alone.
 */
class UpdateTwoMinsDisplayRequest extends TwoMinsAdminRequest
{
    public function rules(): array
    {
        return [
            'sport' => $this->sportRule(),
            'board' => $this->boardRule(),
            'hidden' => ['sometimes', 'boolean'],
            'status' => $this->statusRule(),
        ];
    }
}
