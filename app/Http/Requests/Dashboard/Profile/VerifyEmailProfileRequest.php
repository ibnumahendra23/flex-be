<?php

namespace App\Http\Requests\Dashboard\Profile;

use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="VerifyEmailProfileRequest",
 *     type="object",
 *     required={"email_verification_code"},
 *     @OA\Property(property="email_verification_code", type="integer", example=123456)
 * )
 */
class VerifyEmailProfileRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email_verification_code' => ['required', 'integer'],
        ];
    }
}
