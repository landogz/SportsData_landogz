<?php

namespace App\Http\Requests\Mlb2026Admin;

use App\Services\Mlb2026Admin\Mlb2026AdminGridService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMlb2026AdminIssueRequest extends FormRequest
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
            'grid_entry_id'  => ['nullable', 'uuid', 'exists:mlb2026_admin_grid_entries,id'],
            'issue_date'     => ['required', 'date'],
            'team_id'        => ['required', 'string', 'max:12'],
            'section'        => ['required', 'string', Rule::in(array_keys(Mlb2026AdminGridService::SECTIONS))],
            'tab'            => ['required', 'string', Rule::in(array_keys(Mlb2026AdminGridService::TABS))],
            'core_wl'        => ['nullable', 'string', 'max:24'],
            'mrt_wl'         => ['nullable', 'string', 'max:24'],
            'description'    => ['nullable', 'string', 'max:2000'],
            'display_change' => ['sometimes', 'boolean'],
        ];
    }
}
