<?php

namespace App\Http\Requests\Dashboard\Project;

use App\Enums\ProjectStatusEnum;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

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
            'name' => ['nullable', 'string', 'max:255'],
            'description' => ['string', 'nullable'],
            'status' => ['nullable', Rule::enum(ProjectStatusEnum::class)],
            'start_date' => ['date', 'nullable'],
            'end_date' => ['date', 'nullable'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'profit' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
