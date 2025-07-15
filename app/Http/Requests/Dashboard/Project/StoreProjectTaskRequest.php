<?php

namespace App\Http\Requests\Dashboard\Project;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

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
            'assign_to' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'start_date' => ['required', 'string', 'max:255'],
            'end_date' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(['open', 'in_progress', 'completed', 'cancelled'])],
        ];
    }
}
