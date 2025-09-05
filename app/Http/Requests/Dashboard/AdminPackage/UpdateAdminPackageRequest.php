<?php

namespace App\Http\Requests\Dashboard\AdminPackage;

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
class UpdateAdminPackageRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'packages'                       => 'required|array',
            'packages.*.package_id'          => 'required|uuid',
            'packages.*.items'               => 'required|array|min:1',
            'packages.*.items.*.item_id'     => 'required|uuid',
            'packages.*.items.*.data'        => 'required|array',
            'packages.*.items.*.data.unit_amount'       => 'required|integer|min:0',
            'packages.*.items.*.data.trial_period'      => 'nullable|integer|min:0',
            'packages.*.items.*.data.discount_amount'   => 'nullable|integer|min:0',
            'packages.*.items.*.data.discount_valid_at' => 'nullable|integer|min:0',
        ];
    }
}
