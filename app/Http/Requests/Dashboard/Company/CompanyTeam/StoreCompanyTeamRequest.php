<?php

namespace App\Http\Requests\Dashboard\Company\CompanyTeam;

use App\Http\Requests\BaseRequest;

class StoreCompanyTeamRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'color' => ['required', 'string', 'max:255'],
        ];
    }
}
