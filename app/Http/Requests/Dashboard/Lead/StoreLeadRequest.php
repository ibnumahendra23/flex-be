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

            'lead_addresses.street' => ['required', 'string', 'max:255'],
            'lead_addresses.postal_code' => ['required', 'string', 'max:10'],
            'lead_addresses.house_number' => ['required', 'string', 'max:10'],
            'lead_addresses.house_number_addition' => ['nullable', 'string', 'max:10'],
            'lead_addresses.city' => ['required', 'string', 'max:255'],
            'lead_addresses.province' => ['required', 'string', 'max:255'],

            'status' => ['nullable', Rule::enum(LeadStatusEnum::class)],
        ];
    }
}
