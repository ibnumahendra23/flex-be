<?php

namespace App\Http\Requests\Dashboard\Invoice;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateInvoiceRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'appointment_id' => ['nullable', 'uuid', 'exists:appointments,id'],
            'leads' => ['required', 'array', 'min:1', 'exists:leads,id'],
            'project_id' => 'nullable|uuid|exists:projects,id',
            'description' => 'required|string',
            'notes' => 'nullable|string',
            'payment_date' => 'required|date',
            'expiration_date' => 'required|string',
            'status' => 'required|string',

            'subtotal' => ['required', 'numeric', 'min:0'],
            'vat_amount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'discount_type' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'total_inc_vat' => ['nullable', 'numeric','min:0'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'string', 'max:50'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.title' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string', 'max:1000'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.vat_amount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.total' => ['required', 'numeric'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],

            'address.street' => ['required', 'string', 'max:255'],
            'address.postal_code' => ['required', 'string', 'max:10'],
            'address.house_number' => ['required', 'string', 'max:10'],
            'address.house_number_addition' => ['nullable', 'string', 'max:10'],
            'address.city' => ['required', 'string', 'max:255'],
            'address.province' => ['required', 'string', 'max:255'],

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
