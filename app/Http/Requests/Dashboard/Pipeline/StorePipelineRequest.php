<?php

namespace App\Http\Requests\Dashboard\Pipeline;

use Illuminate\Foundation\Http\FormRequest;

class StorePipelineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lead_id' => ['required', 'uuid', 'exists:leads,id'],
            'pipeline_card_id' => ['required', 'uuid', 'exists:pipeline_cards,id'],
            'warranty' => ['nullable', 'integer', 'min:0'],
        ];
    }
}