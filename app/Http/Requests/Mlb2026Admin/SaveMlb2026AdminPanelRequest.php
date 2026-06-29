<?php

namespace App\Http\Requests\Mlb2026Admin;

use Illuminate\Foundation\Http\FormRequest;

class SaveMlb2026AdminPanelRequest extends FormRequest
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
            'view_date'       => ['required', 'date'],
            'daily.w'         => ['required', 'integer', 'min:0'],
            'daily.l'         => ['required', 'integer', 'min:0'],
            'daily.dollars'   => ['nullable', 'integer'],
            'weekly.w'        => ['required', 'integer', 'min:0'],
            'weekly.l'        => ['required', 'integer', 'min:0'],
            'weekly.dollars'  => ['nullable', 'integer'],
            'last_week.w'     => ['required', 'integer', 'min:0'],
            'last_week.l'     => ['required', 'integer', 'min:0'],
            'last_week.dollars' => ['nullable', 'integer'],
            'pnl.w'           => ['required', 'integer', 'min:0'],
            'pnl.l'           => ['required', 'integer', 'min:0'],
            'pnl.dollars'     => ['nullable', 'integer'],
        ];
    }
}
