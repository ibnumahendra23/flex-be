<?php

namespace App\Http\Requests\Dashboard\Project;

use App\Enums\ProjectStatusEnum;
use App\Http\Requests\BaseRequest;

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
