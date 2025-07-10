<?php

namespace App\Http\Requests\Dashboard\Project;

use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="StoreProjectNoteRequest",
 *     type="object",
 *     required={"name", "status"},
 *     @OA\Property(property="name", type="string", example="Updated Project Name"),
 *     @OA\Property(property="description", type="string", example="Updated project description."),
 *     @OA\Property(property="status", type="string", enum={"active", "inactive"}, example="active")
 * )
 */
class StoreProjectNoteRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'notes' => ['nullable', 'array'],
            'notes.*.id' => ['nullable', 'string', 'max:255'],
            'notes.*.created_by' => ['required', 'string', 'max:255'],
            'notes.*.assign_to' => ['required', 'string', 'max:255'],
            'notes.*.notes' => ['required', 'string', 'max:255'],
        ];
    }
}
