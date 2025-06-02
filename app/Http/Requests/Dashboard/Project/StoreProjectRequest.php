<?php

namespace App\Http\Requests\Dashboard\Project;

use App\Enums\ProjectStatusEnum;
use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="StoreProjectRequest",
 *     type="object",
 *     required={"name", "status"},
 *     @OA\Property(property="name", type="string", example="New Project"),
 *     @OA\Property(property="description", type="string", example="This is a new project."),
 *     @OA\Property(property="status", type="string", enum={"active", "inactive"}, example="active")
 * )
 */
class StoreProjectRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:' . implode(',', ProjectStatusEnum::values()), // Use values() to get string values
        ];
    }
}
