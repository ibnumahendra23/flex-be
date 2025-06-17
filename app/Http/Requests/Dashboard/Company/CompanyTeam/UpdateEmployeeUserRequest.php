<?php

namespace App\Http\Requests\Dashboard\Company\CompanyTeam;


use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="UpdateEmployeeUserRequest",
 *     type="object",
 *     required={"name","color"},
 *     @OA\Property(property="name", type="string", example="Team A"),
 *     @OA\Property(property="description", type="string", example="A description"),
 *     @OA\Property(property="color", type="string", example="#FF0000")
 * )
 */
class UpdateEmployeeUserRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}
