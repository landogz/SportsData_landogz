<?php

namespace App\Http\Requests\CbbScheduleBuilder;

use Illuminate\Foundation\Http\FormRequest;

class PreviewCbbScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'files' => 'required|array|min:1',
            'files.*' => 'required|file|max:51200',
            'conferences' => 'nullable|array',
            'conferences.*' => 'string|max:16',
            'fill_espn' => 'nullable|boolean',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('fill_espn')) {
            $v = $this->input('fill_espn');
            $this->merge([
                'fill_espn' => filter_var($v, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool) $v,
            ]);
        }
    }
}
