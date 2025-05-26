<?php

namespace App\Http\Requests\Dashboard\Company;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class StoreCompanyRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'max:255',
                Rule::unique('companies'),
            ],
            'phone' => [
                'required',
                'string',
                'max:255',
                Rule::unique('companies'),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'kvk_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('companies'),
            ],
            'vat_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('companies'),
            ],
            'website' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'address.street' => ['required', 'string', 'max:255'],
            'address.postal_code' => ['required', 'string', 'max:10'],
            'address.house_number' => ['required', 'string', 'max:10'],
            'address.house_number_addition' => ['nullable', 'string', 'max:10'],
            'address.city' => ['required', 'string', 'max:255'],
            'address.province' => ['required', 'string', 'max:255'],
        ];
    }
}
