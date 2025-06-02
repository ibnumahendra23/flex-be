<?php

namespace App\Http\Requests\Dashboard\Company;

use App\Http\Requests\BaseRequest;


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
                'string',
                'lowercase',
                'max:255',
            ],
            // 'phone' => [
            //     'required',
            //     'string',
            //     'max:255',
            //     'unique:company_invitations,phone,NULL,id,company_id,' . $this->route('company_id'),
            // ],
            'team_id' => [
                'required',
                'string',
                'exists:company_teams,id',
            ],
        ];
    }
}
