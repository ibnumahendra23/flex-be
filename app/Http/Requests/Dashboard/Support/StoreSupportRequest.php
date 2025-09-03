<?php

namespace App\Http\Requests\Dashboard\Support;

use App\Enums\QuoteStatusEnum;
use App\Enums\SupportCategoryEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSupportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'lead_id' => ['nullable', 'exists:leads,id'],
            'subject' => ['required', 'string', 'max:1000'],
            'message' => ['required', 'string'],
            'category' => ['required', Rule::in(SupportCategoryEnum::values())],
            'priority' => ['required', Rule::in(['low', 'middle', 'high'])],
            'tags' => ['nullable', 'array'],
        ];
    }
}
