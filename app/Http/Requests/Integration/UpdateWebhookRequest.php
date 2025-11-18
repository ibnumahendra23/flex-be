<?php

namespace App\Http\Requests\Integration;

use App\Http\Requests\BaseRequest;

class UpdateWebhookRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'allowed_domains' => ['sometimes', 'array'],
            'allowed_domains.*' => ['string', 'max:255'],
        ];
    }
}
