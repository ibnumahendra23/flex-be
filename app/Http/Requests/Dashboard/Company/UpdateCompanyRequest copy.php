<?php

namespace App\Http\Requests\Dashboard\Company;

use Illuminate\Validation\Rule;
use App\Http\Requests\BaseRequest;


class UpdateCompanyRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->user()?->companies()->first()?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'max:255',
                Rule::unique('companies')->ignore($id)
            ],
            'phone' => [
                'required',
                'string',
                'max:255',
                Rule::unique('companies')->ignore($id)
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'kvk_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('companies')->ignore($id)
            ],
            'vat_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('companies')->ignore($id)
            ],
            'website' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // Address
            'address.street' => ['required', 'string', 'max:255'],
            'address.postal_code' => ['required', 'string', 'max:10'],
            'address.house_number' => ['required', 'string', 'max:10'],
            'address.house_number_addition' => ['nullable', 'string', 'max:10'],
            'address.city' => ['required', 'string', 'max:255'],
            'address.province' => ['required', 'string', 'max:255'],
        ];
    }
}
