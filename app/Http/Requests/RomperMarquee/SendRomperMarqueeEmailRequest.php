<?php

namespace App\Http\Requests\RomperMarquee;

use Illuminate\Foundation\Http\FormRequest;

class SendRomperMarqueeEmailRequest extends FormRequest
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
        return [
            'to_ids' => 'required|array|min:1',
            'to_ids.*' => 'integer|exists:email_list,id',
            'subject' => 'required|string|max:255',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'to_ids.required' => 'Select at least one recipient.',
            'to_ids.min' => 'Select at least one recipient.',
            'subject.required' => 'Enter a subject.',
        ];
    }
}
