<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\ProjectStatusEnum;
use App\DTOs\ProjectDTO;
use App\Http\Requests\BaseRequest;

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

    public function toDTO(): ProjectDTO
    {
        return ProjectDTO::fromArray($this->validated());
    }
}
