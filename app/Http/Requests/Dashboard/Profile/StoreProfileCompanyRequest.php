<?php

namespace App\Http\Requests\Dashboard\Profile;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;
use App\DTOs\Dashboard\Profile\ProfileDTO;

class StoreProfileCompanyRequest extends BaseRequest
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

            // 'status' => ['nullable', Rule::enum(LeadStatusEnum::class)],
        ];
    }

    public function toDTO(): ProfileDTO
    {
        $validated = $this->validated();

        return new ProfileDTO(
            $validated['name'],
            $validated['email'],
            $validated['phone'] ?? null,
            $validated['address']['street'],
            $validated['address']['postal_code'],
            $validated['address']['house_number'],
            $validated['address']['house_number_addition'] ?? null,
            $validated['address']['city'],
            $validated['address']['province'],
            // LeadStatusEnum::tryFrom($validated['status'] ?? LeadStatusEnum::NEW->value),
        );
    }
}
