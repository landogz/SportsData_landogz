<?php

namespace App\Http\Requests\RomperLobby;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMarqueeIndicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'game_date' => 'sometimes|required|date_format:Y-m-d',
            'slot' => 'sometimes|required|string|in:F,f,1,2,3,4',
            'capper' => 'nullable|string|max:120',
            'play' => 'nullable|string|max:255',
            'risk' => 'sometimes|required|numeric',
            'potential' => 'sometimes|required|numeric',
            'actual' => 'nullable',
            'actual_note' => 'nullable|string|max:64',
            'is_win' => 'nullable|boolean',
            'is_loss' => 'nullable|boolean',
        ];
    }
}
