<?php

namespace App\Http\Requests\Mlb2026Admin;

use App\Services\Mlb2026Admin\Mlb2026AdminGridService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMlb2026AdminGridEntryRequest extends FormRequest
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
            'entry_date' => ['required', 'date'],
            'team_id'    => ['required', 'string', 'max:12'],
            'section'    => ['required', 'string', Rule::in(array_keys(Mlb2026AdminGridService::SECTIONS))],
            'tab'        => ['required', 'string', Rule::in(array_keys(Mlb2026AdminGridService::TABS))],
            'core_wl'    => ['nullable', 'string', 'max:24'],
            'mrt_wl'     => ['nullable', 'string', 'max:24'],
            'hidden'     => ['sometimes', 'boolean'],
            'field_overrides' => ['sometimes', 'array'],
            'field_overrides.dayWeek'   => ['nullable', 'string', 'max:32'],
            'field_overrides.siteDy'    => ['nullable', 'string', 'max:32'],
            'field_overrides.gameNum'   => ['nullable', 'string', 'max:32'],
            'field_overrides.serMRT'    => ['nullable', 'string', 'max:32'],
            'field_overrides.serSite'   => ['nullable', 'string', 'max:32'],
            'field_overrides.goodLabel' => ['nullable', 'string', 'max:32'],
            'field_overrides.goodVal'   => ['nullable', 'string', 'max:32'],
        ];
    }
}
