<?php

namespace App\Http\Requests\Dashboard\Project;

use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="StoreProjectTaskRequest",
 *     type="object",
 *     required={"name", "status"},
 *     @OA\Property(property="name", type="string", example="Updated Project Name"),
 *     @OA\Property(property="description", type="string", example="Updated project description."),
 *     @OA\Property(property="status", type="string", enum={"active", "inactive"}, example="active")
 * )
 */
class StoreProjectTaskRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => ['nullable', 'string', 'max:255'],
            'created_by' => ['required', 'string', 'max:255'],
            'assign_to' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'expiration_date' => ['required', 'string', 'max:255'],
        ];
    }
}
