<?php

namespace App\Http\Requests\Dashboard\Agreement;

use App\Enums\AgreementStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAgreementRequest extends FormRequest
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

            'payment' => ['required', 'array', 'min:1'],
            'payment.*payment_method' => ['required', 'string', 'max:255'],
            'payment.*total_cash' => ['required', 'numeric', 'min:0'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.percentage' => ['required', 'integer', 'min:1'],
            'items.*.product_id' => ['nullable', 'string', 'max:50'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.title' => ['required', 'string', 'max:255'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.vat_amount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.total' => ['required', 'numeric'],

            'exclusions' => ['nullable', 'array', 'min:1'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:2048', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],


        ];
    }
}
