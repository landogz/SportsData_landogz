<?php

namespace App\Http\Requests\FourCore;

use Illuminate\Foundation\Http\FormRequest;

class RolloverRequest extends FormRequest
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
            'from' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'to' => ['nullable', 'integer', 'min:2000', 'max:2100'],
        ];
    }

    public function fromSeason(): ?int
    {
        $from = $this->input('from');

        return $from === null || $from === '' ? null : (int) $from;
    }

    public function toSeason(): ?int
    {
        $to = $this->input('to');

        return $to === null || $to === '' ? null : (int) $to;
    }
}
