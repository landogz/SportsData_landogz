<?php

namespace App\Http\Requests\Wnba4Core;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWnba4CoreScoreboardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'season' => ['required', 'integer', 'min:2020', 'max:2100'],
            'wins'   => ['required', 'integer', 'min:0', 'max:9999'],
            'losses' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
