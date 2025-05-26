<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Validation\Rule;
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
            'phone' => [
                'required',
                'string',
                'max:255',
            ],
            'team_id' => [
                'required',
                'string',
                
            ],
        ];
    }
}
