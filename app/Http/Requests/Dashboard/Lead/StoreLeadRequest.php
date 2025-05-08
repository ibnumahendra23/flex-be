<?php

namespace App\Http\Requests\Dashboard\Project;

use App\DTOs\Dashboard\LeadDTO;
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
                'email:filter',
                'email:dns',
                'lowercase',
                'max:255',
                Rule::unique('users')->whereNull('deleted_at'),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('users')->whereNull('deleted_at'),
            ],
            'address' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:10'],
            'house_number' => ['required', 'string', 'max:10'],
            'house_number_addition' => ['nullable', 'string', 'max:10'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(LeadStatusEnum::class)],
        ];
    }

    public function toDTO(): LeadDTO
    {
        $validated = $this->validated();

        return new LeadDTO(
            $validated['name'],
            $validated['email'],
            $validated['phone'] ?? null,
            $validated['address'],
            $validated['postal_code'],
            $validated['house_number'],
            $validated['house_number_addition'] ?? null,
            $validated['city'],
            $validated['province'],
            LeadStatusEnum::tryFrom($validated['status'] ?? LeadStatusEnum::NEW->value)
        );
    }
}
