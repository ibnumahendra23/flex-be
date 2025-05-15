<?php

namespace App\Http\Requests\Dashboard\Profile;


use App\Http\Requests\BaseRequest;

class StoreProfileRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}
