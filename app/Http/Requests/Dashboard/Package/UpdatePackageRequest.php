<?php

namespace App\Http\Requests\Dashboard\Package;

use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="UpdatePackageRequest",
 *     type="object",
 *     required={"package_id"},
 *     @OA\Property(property="package_id", type="integer", example=1, description="ID of the package to subscribe to"),
 *     @OA\Property(property="notes", type="string", example="Upgrade to premium package", description="Optional notes for the package update")
 * )
 */
class UpdatePackageRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'package_item_id' => 'required|string|exists:package_items,id',
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
