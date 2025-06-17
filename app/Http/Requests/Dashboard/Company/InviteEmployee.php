<?php

namespace App\Http\Requests\Dashboard\Company;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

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
            'name' => ['string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'max:255',
            ],
            'phone' => [
                'required',
                'string',
                'lowercase',
                'max:255',
                'unique:company_invitations,phone',
            ],
            'company_user_role_id' => [
                'string',
                'max:255',
                'exists:company_user_roles,id',
            ],
            'work_days' => [
                'required',
                'array',
            ],
            'start_time' => [
                'required',
                'string',
            ],
            'end_time' => [
                'required',
                'string',
            ],
        ];
    }
}
