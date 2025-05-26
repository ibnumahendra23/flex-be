<?php

namespace App\Http\Requests\Dashboard\Company;

use App\Http\Requests\BaseRequest;


class InviteUserRequest extends BaseRequest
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
