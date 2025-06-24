<?php

namespace App\Http\Requests\Dashboard\Product;


use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="StoreProfileRequest",
 *     type="object",
 *     required={"name"},
 *     @OA\Property(property="name", type="string", example="John Doe")
 * )
 */
class StoreCategoryProductRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'max:1000'],
        ];
    }
}
