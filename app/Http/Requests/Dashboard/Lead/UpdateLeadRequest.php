<?php

namespace App\Http\Requests\Dashboard\LEad;

use App\DTOs\Dashboard\LeadDTO;
use App\Enums\LeadStatusEnum;
use Illuminate\Validation\Rule;
use App\Http\Requests\BaseRequest;


class UpdateLeadRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $leadId = $this->route('data')?->id ?? null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email:filter',
                'email:dns',
                'lowercase',
                'max:255',
                Rule::unique('leads')->ignore($leadId)->whereNull('deleted_at'),
            ],
            'phone' => [
                'required',
                'string',
                'max:255',
                Rule::unique('leads')->ignore($leadId)->whereNull('deleted_at'),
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

    public function toDTO(): LeadDTO
    {
        $validated = $this->validated();

        return new LeadDTO(
            $validated['name'],
            $validated['email'],
            $validated['phone'],
            $validated['address']['street'],
            $validated['address']['postal_code'],
            $validated['address']['house_number'],
            $validated['address']['house_number_addition'] ?? null,
            $validated['address']['city'],
            $validated['address']['province'],
            LeadStatusEnum::tryFrom($validated['status'] ?? LeadStatusEnum::NEW->value)
        );
    }
}
