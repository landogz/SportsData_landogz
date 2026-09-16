<?php

namespace App\Http\Requests\Bobo;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateBoboPropsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $sports = config('bobo.sports', []);
        $sportKeys = array_keys($sports);
        $marketKeys = [];
        foreach ($sports as $sportCfg) {
            foreach (array_keys($sportCfg['markets'] ?? []) as $key) {
                $marketKeys[$key] = true;
            }
        }

        return [
            'sport' => ['required', 'string', Rule::in($sportKeys)],
            'date' => ['required', 'date_format:Y-m-d'],
            'markets' => ['required', 'array', 'min:1'],
            'markets.*' => ['required', 'string', Rule::in(array_keys($marketKeys))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sport.required' => 'Select a sport.',
            'date.required' => 'Select a date.',
            'markets.required' => 'Select at least one market.',
            'markets.min' => 'Select at least one market.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $sport = strtoupper((string) $this->input('sport', ''));
            $markets = array_values(array_filter(array_map('strval', (array) $this->input('markets', []))));
            $sportMarkets = array_keys(config('bobo.sports.'.$sport.'.markets', []));

            foreach ($markets as $market) {
                if (! in_array($market, $sportMarkets, true)) {
                    $validator->errors()->add('markets', 'Invalid market for '.$sport.'.');
                    break;
                }
            }
        });
    }
}
