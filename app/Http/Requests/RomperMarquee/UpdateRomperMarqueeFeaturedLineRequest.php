<?php

namespace App\Http\Requests\RomperMarquee;

use App\Services\RomperMarquee\RomperMarqueeFeaturedLineService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRomperMarqueeFeaturedLineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->exists('wager_type')) {
            $this->merge([
                'wager_type' => strtoupper(trim((string) $this->input('wager_type'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'price' => 'nullable|string|max:16',
            'wager_type' => ['nullable', 'string', Rule::in(array_merge(RomperMarqueeFeaturedLineService::WAGER_TYPES, ['']))],
            'line' => 'nullable|string|max:24',
        ];
    }
}
