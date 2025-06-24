<?php

namespace App\Http\Requests\Dashboard\Company\CompanyAgenda;

use App\Http\Requests\BaseRequest;

class UpdateAgendaColorRequest extends BaseRequest
{
    /**
     * @OA\Schema(
     *     schema="UpdateAgendaColorRequest",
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
            '*.id' => ['required','string', 'max:255'],
            '*.color' => ['required','string', 'max:255'],
        ];
    }
}
