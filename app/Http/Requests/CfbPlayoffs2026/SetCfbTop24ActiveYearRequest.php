<?php

namespace App\Http\Requests\CfbPlayoffs2026;

use App\Services\CfbPlayoffs2026\CfbTop24Service;
use Illuminate\Foundation\Http\FormRequest;

class SetCfbTop24ActiveYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'year' => ['required', 'integer', 'min:' . CfbTop24Service::minYear(), 'max:' . CfbTop24Service::maxYear()],
        ];
    }
}
