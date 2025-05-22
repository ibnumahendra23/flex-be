<?php

namespace App\Http\Requests\Dashboard\Company\CompanyTeam;

use App\Enums\LeadStatusEnum;
use Illuminate\Validation\Rule;
use App\Http\Requests\BaseRequest;

class UpdateCompanyTeamRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $leadId = $this->route('data')?->id ?? null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'color' => ['required', 'string', 'max:255']
        ];
    }
}
