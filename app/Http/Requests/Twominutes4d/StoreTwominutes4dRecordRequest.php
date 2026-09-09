<?php

namespace App\Http\Requests\Twominutes4d;

use Illuminate\Foundation\Http\FormRequest;

class StoreTwominutes4dRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'sport' => 'required|string|in:nba,cbb,nfl,cfb',
            'team' => 'required|string|max:120',
            'game_date' => 'nullable|date',
            'rot' => 'nullable|integer',
            'tc' => 'nullable|string|max:64',
            'mrt' => 'nullable|string|max:64',
            'streak' => 'nullable|string|max:120',
            'type' => 'nullable|string|max:32',
            'role' => 'nullable|string|max:191',
            'current_line' => 'nullable|string|max:32',
            'avg_line' => 'nullable|string|max:32',
            'avg_ld' => 'nullable|string|max:32',
            'this_year' => 'nullable|string|max:64',
            'overall' => 'nullable|string|max:64',
            'pct' => 'nullable|string|max:32',
            'loss_1' => 'nullable|string|max:64',
            'loss_2' => 'nullable|string|max:64',
            'loss_3' => 'nullable|string|max:64',
            'is_national_tv' => 'nullable|boolean',
            'is_top24' => 'nullable|boolean',
        ];
    }
}
