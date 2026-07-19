<?php

namespace App\Http\Requests\Bobo;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateBoboPropsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'sport' => ['required', 'string', Rule::in(['NBA', 'WNBA'])],
            'date' => ['required', 'date_format:Y-m-d'],
            'markets' => ['required', 'array', 'min:1'],
            'markets.*' => ['required', 'string', Rule::in(['pts', 'pra'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sport.required' => 'Select NBA or WNBA.',
            'date.required' => 'Select a date.',
            'markets.required' => 'Select at least one market.',
            'markets.min' => 'Select at least one market.',
        ];
    }
}
