<?php

namespace App\Http\Requests\Dashboard\Agreement;

use App\Enums\AgreementStatusEnum;
use App\Enums\AgreementPaymentMethodEnum;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateAgreementRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'appointment_id' => ['nullable', 'uuid', 'exists:appointments,id'],
            'leads' => ['nullable', 'array', 'exists:leads,id'],
            'leads.*' => ['uuid'],

            'quotes' => ['nullable', 'array'],
            'quotes.*' => ['uuid'],

            'description' => ['sometimes', 'required', 'string', 'max:255'],
            'description_work' => ['nullable', 'string', 'max:1000'],
            'warranty' => ['sometimes', 'required', 'integer', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'status' => ['nullable', Rule::enum(AgreementStatusEnum::class)],
            'general_term_conditions' => ['sometimes', 'required', 'string'],

            'subtotal' => ['sometimes', 'required', 'numeric', 'min:0'],
            'vat_amount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'discount_type' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'total_amount' => ['sometimes', 'required', 'numeric', 'min:0'],

            'payment' => ['sometimes', 'required', 'array'],
            'payment.payment_method' => ['required_with:payment', Rule::enum(AgreementPaymentMethodEnum::class)],
            'payment.total_cash' => ['required_with:payment', 'numeric', 'min:0'],
            'payment.terms' => ['nullable', 'array'],
            'payment.terms.*.description' => ['required_with:payment.terms', 'string', 'max:255'],
            'payment.terms.*.status' => ['required_with:payment.terms', 'string', 'max:50'],
            'payment.terms.*.percentage' => ['required_with:payment.terms', 'numeric', 'min:0'],
            'payment.terms.*.total_price' => ['required_with:payment.terms', 'numeric', 'min:0'],

            'items' => ['sometimes', 'required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'string', 'max:50'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.title' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string', 'max:1000'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.vat_amount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.total' => ['required', 'numeric'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.quote_id' => ['nullable', 'uuid', 'exists:quotes,id'],

            'address.street' => ['sometimes', 'string', 'max:255'],
            'address.postal_code' => ['sometimes', 'string', 'max:10'],
            'address.house_number' => ['sometimes', 'string', 'max:10'],
            'address.house_number_addition' => ['nullable', 'string', 'max:10'],
            'address.city' => ['sometimes', 'string', 'max:255'],
            'address.province' => ['sometimes', 'string', 'max:255'],

            'exclusions' => ['nullable', 'array'],
            'exclusions.*' => ['string', 'max:255'],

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
}
