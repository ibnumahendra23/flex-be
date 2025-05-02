<?php

namespace App\Http\Requests\Dashboard\Profile;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\ProjectStatusEnum;
use App\DTOs\Dashboard\ProjectDTO;
use App\Http\Requests\BaseRequest;

class StoreProfileRequest extends BaseRequest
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

    /**
     * Convert validated data to ProjectDTO.
     *
     * @return ProjectDTO
     */
    public function toDTO(): ProjectDTO
    {
        $validated = $this->validated();
        return new ProjectDTO(
            $validated['name'],
            $validated['description'] ?? null,
            ProjectStatusEnum::from($validated['status'])
        );
    }
}
