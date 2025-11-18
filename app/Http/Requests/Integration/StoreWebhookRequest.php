<?php

namespace App\Http\Requests\Integration;

use App\Http\Requests\BaseRequest;

class StoreWebhookRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'event' => ['required', 'in:wordpress.form_submitted'],
            'is_active' => ['nullable', 'boolean'],
            'allowed_domains' => ['nullable', 'array'],
            'allowed_domains.*' => ['string', 'max:255'],
            'secret_token' => ['nullable', 'string', 'min:16', 'max:255'],
        ];
    }
}
