<?php

namespace App\Http\Requests\Insidescore\Checkout;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CreateCheckoutOrderRequest extends FormRequest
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
        $memberships = array_keys(config('insidescore_checkout.memberships', []));
        $packages = array_keys(config('insidescore_checkout.packages', []));

        return [
            'membership_code' => ['nullable', 'string', Rule::in($memberships)],
            'package_code' => ['nullable', 'string', Rule::in($packages)],
            // Marc: name and/or ID for a specific inmate; both blank = general donation pool.
            'inmate_number' => ['nullable', 'string', 'max:32'],
            'inmate_name' => ['nullable', 'string', 'max:120'],
            'inmate_facility_id' => ['nullable', 'integer', 'exists:inmate_facilities,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $membership = trim((string) $this->input('membership_code', ''));
            $package = trim((string) $this->input('package_code', ''));
            if ($membership === '' && $package === '') {
                $v->errors()->add('package_code', 'Select a membership and/or a package.');
            }
        });
    }
}
