<?php

namespace App\Http\Requests\Dashboard\Profile;

use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="UpdateProfileRequest",
 *     type="object",
 *     required={"name"},
 *     @OA\Property(property="name", type="string", example="John Doe")
 * )
 */
class UpdateProfileRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}
