<?php

namespace App\Http\Requests\CbbScheduleBuilder;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PreviewCbbScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'sport' => 'nullable|string|in:cbb,nba,cfb,nfl',
            'source' => 'nullable|string|in:upload,espn',
            'files' => 'nullable|array|min:1',
            'files.*' => 'file|max:51200',
            'date' => 'nullable|string|max:32',
            'date_from' => 'nullable|string|max:32',
            'date_to' => 'nullable|string|max:32',
            'conferences' => 'nullable|array',
            'conferences.*' => 'string|max:16',
            'fill_espn' => 'nullable|boolean',
            'with_odds' => 'nullable|boolean',
            'format_35' => 'nullable|boolean',
        ];
    }

    protected function prepareForValidation(): void
    {
        foreach (['fill_espn', 'with_odds', 'format_35'] as $key) {
            if ($this->has($key)) {
                $v = $this->input($key);
                $this->merge([
                    $key => filter_var($v, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool) $v,
                ]);
            }
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $sport = strtolower((string) $this->input('sport', 'cbb'));
            $defaultSource = ($sport !== '' && $sport !== 'cbb') ? 'espn' : 'upload';
            $source = strtolower((string) $this->input('source', $defaultSource));
            if ($source === 'espn') {
                $hasDay = filled($this->input('date'));
                $hasRange = filled($this->input('date_from')) && filled($this->input('date_to'));
                if (! $hasDay && ! $hasRange) {
                    $v->errors()->add('date', 'ESPN build requires date or date_from + date_to.');
                }

                return;
            }
            $files = $this->file('files', []);
            if (! is_array($files)) {
                $files = $files ? [$files] : [];
            }
            if ($files === []) {
                $v->errors()->add('files', 'Upload at least one file, or switch to Build from ESPN.');
            }
        });
    }
}
