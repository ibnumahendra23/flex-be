<?php

namespace App\Http\Requests\Dashboard\Agreement;

use App\Enums\AgreementStatusEnum;
use App\Enums\AgreementPaymentMethodEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAgreementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'appointment_id' => ['nullable', 'uuid', 'exists:appointments,id'],
            'leads' => ['nullable', 'array', 'min:1', 'exists:leads,id'],
            'leads.*' => ['uuid'],

            'quotes' => ['nullable', 'array', 'min:1'],
            'quotes.*' => ['uuid'],

            'description' => ['required', 'string', 'max:255'],
            'description_work' => ['nullable', 'string', 'max:1000'],
            'warranty' => ['required', 'integer', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'status' => ['nullable', Rule::enum(AgreementStatusEnum::class)],
            'general_term_conditions' => ['required', 'string'],

            'subtotal' => ['required', 'numeric', 'min:0'],
            'vat_amount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'discount_type' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'total_amount' => ['required', 'numeric', 'min:0'],

            'payment' => ['required', 'array'],
            'payment.payment_method' => ['required', Rule::enum(AgreementPaymentMethodEnum::class)],
            'payment.total_cash' => ['required', 'numeric', 'min:0'],
            'payment.terms' => ['nullable', 'array'],
            'payment.terms.*.description' => ['required_with:payment.terms', 'string', 'max:255'],
            'payment.terms.*.status' => ['required_with:payment.terms', 'string', 'max:50'],
            'payment.terms.*.percentage' => ['required_with:payment.terms', 'numeric', 'min:0'],
            'payment.terms.*.total_price' => ['required_with:payment.terms', 'numeric', 'min:0'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'string', 'max:50'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.title' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string', 'max:1000'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.vat_amount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.total' => ['required', 'numeric'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.quote_id' => ['nullable', 'uuid', 'exists:quotes,id'],

            'address.street' => ['required', 'string', 'max:255'],
            'address.postal_code' => ['required', 'string', 'max:10'],
            'address.house_number' => ['required', 'string', 'max:10'],
            'address.house_number_addition' => ['nullable', 'string', 'max:10'],
            'address.city' => ['required', 'string', 'max:255'],
            'address.province' => ['required', 'string', 'max:255'],

            'exclusions' => ['nullable', 'array'],
            'exclusions.*' => ['string', 'max:255'],

            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:2048', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],
        ];
    }
}
