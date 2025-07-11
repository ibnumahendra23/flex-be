<?php

namespace App\Http\Requests\Dashboard\Company;

use App\Http\Requests\BaseRequest;
use App\Rules\UniqueAcrossUsersAndInvitations;

/**
 * @OA\Schema(
 *     schema="InviteEmployee",
 *     type="object",
 *     required={"name", "email", "team_id"},
 *     @OA\Property(property="name", type="string", example="John Doe"),
 *     @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
 *     @OA\Property(property="team_id", type="string", example="team_1")
 * )
 */
class InviteEmployee extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
{
    return [
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'lowercase',
            'max:255',
            new UniqueAcrossUsersAndInvitations(),
        ],
        'phone' => [
            'required',
            'string',
            'max:255',
            new UniqueAcrossUsersAndInvitations(),
        ],
        'company_user_role_id' => ['required', 'string', 'exists:company_user_roles,id'],
        'work_days' => ['required', 'array', 'min:1'],
        'start_time' => ['required', 'date_format:H:i'],
        'end_time' => ['required', 'date_format:H:i'],
        'day_rate' => ['required', 'numeric', 'min:0'],
    ];
}
}
