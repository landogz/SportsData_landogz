<?php

namespace App\Http\Requests\Twominutes4d;

use Illuminate\Foundation\Http\FormRequest;

class GradeTwominutes4dRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'sport' => 'required|string|in:cfb,nfl',
            'sport_week' => 'nullable|integer|min:0',
            'game_date' => 'nullable|date',
        ];
    }
}
