<?php

namespace App\Http\Requests\Dashboard\Project;

use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="StoreProjectCostRequest",
 *     type="object",
 *     required={"name", "status"},
 *     @OA\Property(property="name", type="string", example="Updated Project Name"),
 *     @OA\Property(property="description", type="string", example="Updated project description."),
 *     @OA\Property(property="status", type="string", enum={"active", "inactive"}, example="active")
 * )
 */
class StoreProjectCostRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'costs' => ['array', 'required'],
        ];
    }
}
