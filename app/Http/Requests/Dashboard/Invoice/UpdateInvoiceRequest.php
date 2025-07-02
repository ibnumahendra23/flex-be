<?php

namespace App\Http\Requests\Dashboard\Invoice;

use App\Http\Requests\BaseRequest;

class UpdateInvoiceRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'leads' => ['required', 'array', 'min:1'],
            'project_id' => 'nullable|uuid|exists:projects,id',
            'description' => 'required|string',
            'notes' => 'nullable|string',
            'payment_date' => 'required|string',
            'status' => 'required|string',
            'vat_amount' => 'nullable|numeric|min:0|max:100',
            'address' => 'required|array|min:1',
            'address.street' => 'required|string',
            'address.postal_code' => 'required|string',
            'address.house_number' => 'required|string',
            'address.house_number_addition' => 'required|string',
            'address.city' => 'required|string',
            'address.province' => 'required|string',

            'discount_amount' => 'nullable|numeric|min:0',
            'subtotal' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|string',
            'total_inc_vat' => 'required|numeric|min:0',

            'items' => ['required', 'array', 'min:1'],
            'items.*.title' => ['required', 'string', 'max:255'],
            'items.*.product_id' => ['nullable', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'items.*.total' => ['required', 'numeric'],
        ];
    }
}
