<?php

namespace App\Http\Requests\Mlb2026Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMlb2026AdminPanelMetricRequest extends FormRequest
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
            'view_date' => ['required', 'date'],
            'period'    => ['required', Rule::in(['daily', 'weekly', 'last_week', 'pnl'])],
            'field'     => ['required', Rule::in(['w', 'l'])],
            'delta'     => ['nullable', 'integer'],
            'value'     => ['nullable', 'integer', 'min:0'],
        ];
    }
}
