<?php

namespace App\Http\Requests\Dashboard\Company\WorkAgreement;

use App\Http\Requests\BaseRequest;

class UpdateWorkAgreementRequest extends BaseRequest
{
    /**
     * @OA\Schema(
     *     schema="UpdateWorkAgreementRequest",
     *     type="object",
     *     required={"name","color","type"},
     *     @OA\Property(property="name", type="string", example="Team A"),
     *     @OA\Property(property="description", type="string", example="A description"),
     *     @OA\Property(property="color", type="string", example="#FF0000"),
     *     @OA\Property(property="type", type="string", example="admin")
     * )
     */

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
{
    return [
        'warranty' => ['required', 'numeric'],

        // Payment object
        'payment' => ['required', 'array'],
        'payment.id' => ['nullable', 'string', 'max:255'],
        'payment.payment_method' => ['required', 'string', 'max:255'],
        'payment.total_cash' => ['required', 'numeric', 'min:0'],

        // Payment terms array
        'payment.terms' => ['required', 'array', 'min:1'],
        'payment.terms.*.id' => ['nullable', 'string', 'max:255'],
        'payment.terms.*.description' => ['required', 'string', 'max:255'],
        'payment.terms.*.status' => ['required', 'string', 'max:100'],
        'payment.terms.*.percentage' => ['required', 'numeric', 'min:0'],
        'payment.terms.*.total_price' => ['required', 'numeric', 'min:0'],

        // Exclusions
        'exclusions' => ['required', 'array', 'min:1'],
        'exclusions.*.id' => ['nullable', 'string', 'max:255'],
        'exclusions.*.description' => ['required', 'string', 'max:255'],
    ];
}

}
