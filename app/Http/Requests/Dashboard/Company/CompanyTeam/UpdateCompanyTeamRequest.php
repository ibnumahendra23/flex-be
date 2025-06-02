<?php

namespace App\Http\Requests\Dashboard\Company\CompanyTeam;


use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="UpdateCompanyTeamRequest",
 *     type="object",
 *     required={"name","color"},
 *     @OA\Property(property="name", type="string", example="Team A"),
 *     @OA\Property(property="description", type="string", example="A description"),
 *     @OA\Property(property="color", type="string", example="#FF0000")
 * )
 */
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
