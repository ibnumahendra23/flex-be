<?php

namespace App\Http\Requests\Dashboard\Project;

use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="StoreProjectPhotoRequest",
 *     type="object",
 *     required={"name", "status"},
 *     @OA\Property(property="name", type="string", example="Updated Project Name"),
 *     @OA\Property(property="description", type="string", example="Updated project description."),
 *     @OA\Property(property="status", type="string", enum={"active", "inactive"}, example="active")
 * )
 */
class StoreProjectPhotoRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'photos' => ['required', 'array'],
            'photos.*' => ['file', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
        ];
    }
}
