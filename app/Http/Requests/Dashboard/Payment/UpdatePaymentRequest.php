<?php

namespace App\Http\Requests\Dashboard\Payment;

use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="UpdatePaymentRequest",
 *     type="object",
 *     required={"payment_method_id"},
 *     @OA\Property(property="payment_method_id", type="string", example="pm_1J2Y3Z4A5B6C7D8E9F0G"),
 *     @OA\Property(property="billing_address", type="object",
 *         @OA\Property(property="street", type="string", example="Main St 123"),
 *         @OA\Property(property="city", type="string", example="Amsterdam"),
 *         @OA\Property(property="postal_code", type="string", example="1234AB"),
 *         @OA\Property(property="country", type="string", example="NL")
 *     )
 * )
 */
class UpdatePaymentRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_method_id' => ['required', 'string'],
            'billing_address.street' => ['nullable', 'string', 'max:255'],
            'billing_address.city' => ['nullable', 'string', 'max:255'],
            'billing_address.postal_code' => ['nullable', 'string', 'max:20'],
            'billing_address.country' => ['nullable', 'string', 'max:2'],
        ];
    }
}
