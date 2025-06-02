<?php

namespace App\Http\Requests\Dashboard\Company;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * @OA\Schema(
 *     schema="StoreCompanyRequest",
 *     type="object",
 *     @OA\Property(property="name", type="string", example="Acme Inc."),
 *     @OA\Property(property="phone", type="string", example="+1234567890"),
 *     @OA\Property(property="email", type="string", example="info@acme.com"),
 *     @OA\Property(property="description", type="string", example="A company description."),
 *     @OA\Property(property="vat_number", type="string", example="NL123456789B01"),
 *     @OA\Property(property="kvk_number", type="string", example="12345678"),
 *     @OA\Property(property="website", type="string", example="https://acme.com"),
 *     @OA\Property(property="logo_url", type="string", example="https://acme.com/logo.png"),
 *     @OA\Property(property="status", type="string", example="active"),
 *     @OA\Property(property="address", type="object"),
 *     @OA\Property(property="users", type="array", @OA\Items(type="object")),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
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
