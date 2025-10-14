<?php

namespace App\Http\Requests\Dashboard\Pipeline;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePipelineCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'color' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'send_email_automatic' => ['nullable', 'boolean'],
            'mail_template' => ['nullable', 'string'],
            'category' => ['nullable', 'string'],
            'subject' => ['nullable', 'string'],
        ];
    }
}
