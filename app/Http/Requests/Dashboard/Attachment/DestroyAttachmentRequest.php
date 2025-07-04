<?php

namespace App\Http\Requests\Dashboard\Attachment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DestroyAttachmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string', Rule::in(['agreement', 'invoice', 'quotation'])],
            'ids' => 'required|array',
            'ids.*' => 'uuid',
        ];
    }
}