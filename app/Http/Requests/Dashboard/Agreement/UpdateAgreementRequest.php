<?php

namespace App\Http\Requests\Dashboard\Agreement;

use App\Enums\AgreementStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAgreementRequest extends FormRequest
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
            'leads' => ['nullable', 'array', 'min:1'],
            'quotes' => ['nullable', 'array', 'min:1'],
            'description' => ['required', 'string', 'max:255'],
            'description_work' => ['nullable', 'string'],
            'warranty' => ['required', 'numeric'],
            'start_date' => ['nullable', 'date'],
            'status' => ['nullable', Rule::enum(AgreementStatusEnum::class)],
            'general_term_conditions' => ['required', 'string'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'discount_type' => ['nullable', 'string', 'max:255'],
            'vat_amount' => ['nullable', 'numeric', 'max:100', 'min:0'],
            
            'total_amount' => ['required', 'numeric', 'min:0'],

            'payment' => ['nullable', 'array', 'min:1'],

            'activities' => ['required', 'array', 'min:1'],
            'activities.*.id' => ['nullable', 'string', 'max:50'],
            'activities.*.quantity' => ['required', 'integer', 'min:1'],
            'activities.*.product_id' => ['nullable', 'string', 'max:50'],
            'activities.*.unit' => ['nullable', 'string', 'max:50'],
            'activities.*.title' => ['required', 'string', 'max:255'],
            'activities.*.description' => ['required', 'string', 'max:255'],
            'activities.*.unit_price' => ['required', 'numeric', 'min:0'],
            'activities.*.vat_amount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'activities.*.total' => ['required', 'numeric'],

            'exclusions' => ['nullable', 'array', 'min:1'],
            'exclusions.*.id' => ['nullable', 'string', 'max:50'],
            'activities.*.description' => ['nullable', 'string', 'max:255'],

            'attachments' => ['nullable', 'array', 'min:1'],
            'attachments.*.id' => ['nullable', 'string', 'max:50'],
            'attachments.*.path' => ['nullable', 'string', 'max:255'],
        ];
    }
}
