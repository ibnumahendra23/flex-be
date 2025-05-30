<?php

namespace App\Http\Requests\Dashboard\Lead;

use App\Enums\LeadStatusEnum;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends BaseRequest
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
                Rule::unique('leads')->whereNull('deleted_at'),
            ],
            'phone' => [
                'required',
                'string',
                'max:255',
                Rule::unique('leads')->whereNull('deleted_at'),
            ],

            'address.street' => ['required', 'string', 'max:255'],
            'address.postal_code' => ['required', 'string', 'max:10'],
            'address.house_number' => ['required', 'string', 'max:10'],
            'address.house_number_addition' => ['nullable', 'string', 'max:10'],
            'address.city' => ['required', 'string', 'max:255'],
            'address.province' => ['required', 'string', 'max:255'],

            'status' => ['nullable', Rule::enum(LeadStatusEnum::class)],
        ];
    }
}
