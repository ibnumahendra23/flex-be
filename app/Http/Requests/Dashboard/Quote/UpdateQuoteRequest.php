<?php

namespace App\Http\Requests\Dashboard\Quote;

use App\Enums\QuoteStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateQuoteRequest extends FormRequest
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
            'items.*.total' => ['required', 'numeric'],

            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['nullable', function ($attribute, $value, $fail) {
                if (is_string($value)) {
                    // Jika string, pastikan berupa URL
                    if (!filter_var($value, FILTER_VALIDATE_URL)) {
                        $fail("The $attribute must be a valid URL.");
                    }
                } elseif ($value instanceof \Illuminate\Http\UploadedFile) {
                    // Jika file, validasi tipe dan ukuran
                    $mimes = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
                    $maxSize = 2048; // dalam KB

                    if (!in_array($value->getClientOriginalExtension(), $mimes)) {
                        $fail("The $attribute must be a file of type: " . implode(', ', $mimes));
                    }

                    if ($value->getSize() / 1024 > $maxSize) {
                        $fail("The $attribute may not be greater than {$maxSize} kilobytes.");
                    }
                } else {
                    $fail("The $attribute must be a valid file or URL.");
                }
            }],
            'urls' => ['nullable', 'array'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'lead_id.exists' => 'The selected client does not exist.',
            'items.min' => 'At least one item is required.',
            'items.*.description.required_with' => 'Item description is required.',
            'items.*.quantity.required_with' => 'Item quantity is required.',
            'items.*.quantity.min' => 'Item quantity must be at least 1.',
            'items.*.unit_price.required_with' => 'Item unit price is required.',
            'items.*.unit_price.min' => 'Item unit price must be at least 0.',
            'valid_until.after' => 'Valid until date must be in the future.',
        ];
    }
}
