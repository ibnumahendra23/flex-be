<?php

namespace App\Http\Requests\Dashboard\FAQ;

use App\Enums\QuoteStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFaqRequest extends FormRequest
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
            'category_id' => ['nullable', 'uuid', 'exists:faq_categories,id'],
            'question' => ['nullable', 'string'],
            'answer' => ['nullable', 'string'],
            'name' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
            'type' => ['nullable', 'string'],

            'attachment' => ['nullable'],
            'attachment' => ['file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,mp4,mov,avi,wmv'],
        ];
    }
}
