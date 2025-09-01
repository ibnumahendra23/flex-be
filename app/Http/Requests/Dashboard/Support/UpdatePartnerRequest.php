<?php

namespace App\Http\Requests\Dashboard\Partner;

use App\Enums\QuoteStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePartnerRequest extends FormRequest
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
            'name' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string'],
            'website' => ['required', 'string'],
            'phone' => ['required', 'string'],
            'benefits.*' => ['nullable', 'array'],
            'benefits.*.id' => ['nullable', 'string'],
            'benefits.*.name' => ['nullable', 'string'],

            'logo' => ['nullable'],
            'logo' => ['file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,mp4,mov,avi,wmv'],
        ];
    }
}
