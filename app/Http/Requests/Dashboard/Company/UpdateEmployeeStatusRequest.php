<?php

namespace App\Http\Requests\Dashboard\Company;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;
use App\Enums\CompanyUserStatusEnum;

/**
 * @OA\Schema(
 *     schema="AcceptEmployee",
 *     type="object",
 *     required={"name", "email", "team_id"},
 *     @OA\Property(property="name", type="string", example="John Doe"),
 *     @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
 *     @OA\Property(property="team_id", type="string", example="team_1")
 * )
 */
class UpdateEmployeeStatusRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in(array_column(CompanyUserStatusEnum::cases(), 'value')),
            ],
        ];
    }
}
