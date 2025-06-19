<?php

namespace App\Http\Requests\Dashboard\Company\CompanyAgenda;

use App\Enums\CompanyTeamTypeEnum;
use App\Http\Requests\BaseRequest;

class StoreCompanyAgendaRequest extends BaseRequest
{
    /**
     * @OA\Schema(
     *     schema="StoreCompanyAgendaRequest",
     *     type="object",
     *     required={"name","color","type"},
     *     @OA\Property(property="name", type="string", example="Team A"),
     *     @OA\Property(property="description", type="string", example="A description"),
     *     @OA\Property(property="color", type="string", example="#FF0000"),
     *     @OA\Property(property="type", type="string", example="admin")
     * )
     */

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            '*.id' => ['string', 'max:255'],
            '*.title' => ['required', 'string', 'max:255'],
            '*.start_time' => ['required', 'date_format:H:i'],
            '*.end_time' => ['required', 'date_format:H:i', 'after:*.start_time'],
            '*.sales_appointment' => ['required', 'integer', 'min:0'],
            '*.executor_appointment' => ['required', 'integer', 'min:0'],
        ];
    }
}
