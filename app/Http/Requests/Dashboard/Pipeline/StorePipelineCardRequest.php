<?php

namespace App\Http\Requests\Dashboard\Pipeline;

use Illuminate\Foundation\Http\FormRequest;

class StorePipelineCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'color' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'send_email_automatic' => ['required', 'boolean'],
            'mail_template' => ['required', 'string'],
            'category' => ['required', 'string'],
            'subject' => ['required', 'string'],
        ];
    }
}
