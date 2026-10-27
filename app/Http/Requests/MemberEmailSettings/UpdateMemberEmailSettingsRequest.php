<?php

namespace App\Http\Requests\MemberEmailSettings;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberEmailSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'receive_marquee_email' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'receive_marquee_email.required' => 'Choose whether to receive Marquee emails.',
        ];
    }
}
