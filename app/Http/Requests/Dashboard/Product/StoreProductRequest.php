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
class StoreProductRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'unit' => ['required', 'string', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'btw_percentage' => ['required', 'numeric', 'between:0,100'],
            'category_id' => ['required', 'exists:company_product_categories,id'],
        ];
    }
}
