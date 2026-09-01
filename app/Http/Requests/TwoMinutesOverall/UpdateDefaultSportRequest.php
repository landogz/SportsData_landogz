<?php

namespace App\Http\Requests\TwoMinutesOverall;

use App\Services\TwoMinutesOverall\TwoMinutesOverallService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDefaultSportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sport' => ['required', 'string', Rule::in(array_merge(['all'], TwoMinutesOverallService::SPORTS))],
        ];
    }
}
