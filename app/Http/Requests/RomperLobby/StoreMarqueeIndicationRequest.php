<?php

namespace App\Http\Requests\RomperLobby;

use Illuminate\Foundation\Http\FormRequest;

class StoreMarqueeIndicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'game_date' => 'required|date_format:Y-m-d',
            'slot' => 'required|string|in:F,f,1,2,3,4',
            'capper' => 'nullable|string|max:120',
            'play' => 'nullable|string|max:255',
            'risk' => 'required|numeric',
            'potential' => 'required|numeric',
            'actual' => 'nullable',
            'actual_note' => 'nullable|string|max:64',
            'is_win' => 'nullable|boolean',
            'is_loss' => 'nullable|boolean',
        ];
    }
}
