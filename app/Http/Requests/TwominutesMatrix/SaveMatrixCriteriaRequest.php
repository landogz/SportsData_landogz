<?php

namespace App\Http\Requests\TwominutesMatrix;

use Illuminate\Foundation\Http\FormRequest;

class SaveMatrixCriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'sport' => ['required', 'string', 'max:16'],
            'game_date' => ['nullable', 'date'],
            'team' => ['required', 'string', 'max:120'],
            'text' => ['required', 'string', 'max:191'],
        ];
    }
}
