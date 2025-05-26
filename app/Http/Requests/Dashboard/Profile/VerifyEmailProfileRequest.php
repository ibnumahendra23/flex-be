<?php

namespace App\Http\Requests\Dashboard\Profile;

use App\Http\Requests\BaseRequest;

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
