<?php

namespace App\Http\Requests\WnbaRawGame;

use App\Services\WnbaTeamService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWnbaRawGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_home' => $this->boolean('is_home'),
            'is_favorite' => $this->boolean('is_favorite'),
        ]);
    }

    public function rules(): array
    {
        $teams = app(WnbaTeamService::class)->franchiseKeys();
        $seasons = config('wnba4core.seasons', []);
        $atsResults = config('wnba4core.ats_results', []);

        return [
            'team' => ['required', 'string', Rule::in($teams)],
            'season' => ['required', 'string', Rule::in($seasons)],
            'game_date' => ['required', 'date'],
            'month' => ['nullable', 'string', 'max:8'],
            'opponent' => ['required', 'string', 'max:32'],
            'score' => ['nullable', 'string', 'max:64'],
            'ats' => ['nullable', 'string', 'max:32'],
            'ats_result' => ['nullable', 'string', Rule::in($atsResults)],
            'ou' => ['nullable', 'string', 'max:32'],
            'is_home' => ['nullable', 'boolean'],
            'is_favorite' => ['nullable', 'boolean'],
        ];
    }
}
