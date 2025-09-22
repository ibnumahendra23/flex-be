<?php

namespace App\Http\Requests\Dashboard\Lead;

use App\Http\Requests\BaseRequest;

class StoreLeadNoteRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'notes' => ['required', 'string'],
        ];
    }
}
