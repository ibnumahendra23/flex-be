<?php

namespace App\Http\Requests\Dashboard\Company;

use Illuminate\Validation\Rule;
use App\Http\Requests\BaseRequest;


/**
 * @OA\Schema(
 *     schema="UpdateCompanyRequest",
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
