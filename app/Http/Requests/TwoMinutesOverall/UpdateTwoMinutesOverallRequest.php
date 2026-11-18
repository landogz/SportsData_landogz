<?php

namespace App\Http\Requests\TwoMinutesOverall;

use App\Services\TwoMinutesOverall\TwoMinutesOverallService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTwoMinutesOverallRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'win' => ['required', 'integer', 'min:0'],
            'loss' => ['required', 'integer', 'min:0'],
            'profit' => ['required', 'integer'],
            'sport_name' => ['required', 'string', Rule::in(TwoMinutesOverallService::SPORTS)],
            'wager_type' => ['required', 'string', Rule::in(TwoMinutesOverallService::TYPES)],
        ];
    }
}
