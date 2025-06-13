<?php

namespace App\Http\Requests\Dashboard\Profile;


use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * @OA\Schema(
 *     schema="CheckEmailRequest",
 *     type="object",
 *     required={"email"},
 *     @OA\Property(property="name", type="string", example="xxx@mail.com")
 * )
 */
class ExistEmailRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'lowercase',
                'max:255',
            ],
        ];
    }
}
