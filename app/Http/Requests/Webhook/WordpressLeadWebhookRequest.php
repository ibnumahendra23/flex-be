<?php

namespace App\Http\Requests\Webhook;

use Illuminate\Foundation\Http\FormRequest;

class WordpressLeadWebhookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string'],
            'address.street' => ['nullable', 'string', 'max:255'],
            'address.house_number' => ['nullable', 'string', 'max:50'],
            'address.house_number_addition' => ['nullable', 'string', 'max:50'],
            'address.postal_code' => ['nullable', 'string', 'max:50'],
            'address.city' => ['nullable', 'string', 'max:120'],
            'address.province' => ['nullable', 'string', 'max:120'],
            'meta' => ['nullable', 'array'],
        ];
    }
}
