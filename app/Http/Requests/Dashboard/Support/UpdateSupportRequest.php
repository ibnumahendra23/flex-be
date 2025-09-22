<?php

namespace App\Http\Requests\Dashboard\Support;

use App\Enums\QuoteStatusEnum;
use App\Enums\SupportCategoryEnum;
use App\Enums\SupportStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupportRequest extends FormRequest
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
            'category' => ['nullable', Rule::in(SupportCategoryEnum::values())],
            'status' => ['nullable', Rule::in(SupportStatusEnum::values())],
            'priority' => ['nullable', Rule::in(['low', 'middle', 'high'])],
        ];
    }
}
