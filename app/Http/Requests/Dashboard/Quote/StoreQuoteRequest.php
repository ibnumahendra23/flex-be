<?php

namespace App\Http\Requests\Dashboard\Quote;

use App\Enums\QuoteStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuoteRequest extends FormRequest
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
            'appointment_id' => ['nullable', 'uuid', 'exists:appointments,id'],
            'leads' => ['required', 'array', 'min:1', 'exists:leads,id'],
            'description' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'address.*' => ['nullable', 'string', 'max:255'],
            'planned_start_date' => ['nullable', 'date'],
            'vat_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'vat_amount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'discount_type' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(QuoteStatusEnum::class)],
            'valid_until' => ['nullable', 'date', 'after:today'],
            'expiration_date' => ['nullable', 'date', 'after:today'],
            'terms_conditions' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.title' => ['required', 'string', 'max:255'],
            'items.*.product_id' => ['nullable', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.vat_amount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.total' => ['required', 'numeric'],

            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:2048', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'lead_id.required' => 'Please select a client.',
            'lead_id.exists' => 'The selected client does not exist.',
            'title.required' => 'Quote title is required.',
            'items.required' => 'At least one item is required.',
            'items.min' => 'At least one item is required.',
            'items.*.description.required' => 'Item description is required.',
            'items.*.quantity.required' => 'Item quantity is required.',
            'items.*.quantity.min' => 'Item quantity must be at least 1.',
            'items.*.unit_price.required' => 'Item unit price is required.',
            'items.*.unit_price.min' => 'Item unit price must be at least 0.',
            'valid_until.after' => 'Valid until date must be in the future.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // No need to merge company_id since it's handled by the service layer
    }
}
