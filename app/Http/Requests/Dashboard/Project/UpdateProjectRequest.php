<?php

namespace App\Http\Requests\Dashboard\Project;

use App\Enums\ProjectStatusEnum;
use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="UpdateProjectRequest",
 *     type="object",
 *     required={"name", "status"},
 *     @OA\Property(property="name", type="string", example="Updated Project Name"),
 *     @OA\Property(property="description", type="string", example="Updated project description."),
 *     @OA\Property(property="status", type="string", enum={"active", "inactive"}, example="active")
 * )
 */
class UpdateProjectRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:' . implode(',', ProjectStatusEnum::values()),
        ];
    }
}
