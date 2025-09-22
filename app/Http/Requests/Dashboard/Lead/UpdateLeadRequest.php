<?php

namespace App\Http\Requests\Dashboard\Lead;

use App\Enums\LeadStatusEnum;
use Illuminate\Validation\Rule;
use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     title="UpdateLeadRequest",
 *     description="Update lead request",
 *     @OA\Property(property="name", type="string", example="John Doe"),
 *     @OA\Property(property="email", type="string", example="john.doe@example.com"),
 *     @OA\Property(property="phone", type="string", example="1234567890"),
 *     @OA\Property(property="address", type="object",
 *         @OA\Property(property="street", type="string", example="123 Main St"),
 *         @OA\Property(property="postal_code", type="string", example="12345"),
 *         @OA\Property(property="house_number", type="string", example="1A"),
 *         @OA\Property(property="house_number_addition", type="string", example="B"),
 *         @OA\Property(property="city", type="string", example="Anytown"),
 *         @OA\Property(property="province", type="string", example="CA")
 *     ),
 *     @OA\Property(property="status", type="string", enum={"new", "contacted", "qualified", "lost"})
 * )
 */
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
            'source' => ['nullable', 'string', 'max:255'],
        ];
    }
}
