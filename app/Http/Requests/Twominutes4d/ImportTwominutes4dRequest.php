<?php

namespace App\Http\Requests\Twominutes4d;

use Illuminate\Foundation\Http\FormRequest;

class ImportTwominutes4dRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'file' => 'required|file|max:51200',
            'sport' => 'nullable|string|max:16',
        ];
    }
}
