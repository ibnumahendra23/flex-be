<?php

namespace App\Http\Resources\Dashboard;

use App\Enums\InvoiceStatusEnum;
use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class PortalInvoiceResource extends BaseResource
{
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'payment_date' => $this->payment_date?->format('Y-m-d'),
            'expiration_date' => $this->payment_date?->format('Y-m-d'),
            'payment_date' => $this->payment_date?->format('Y-m-d'),
            'notes' => $this->notes,
            'description' => $this->description,

            'subtotal' => $this->subtotal,
            'vat_amount' => $this->vat_amount,
            'discount_amount' => $this->discount_amount,
            'discount_type' => $this->discount_type,
            'total_amount' => $this->total_amount,

            'status' => $this->status,
            'payment_url' => $this->hosted_invoice_url,
            'items' => QuoteItemResource::collection($this->whenLoaded('items')),
            'address' => $this->address,

            'leads' => $this->whenLoaded(
                'lead',
                fn() =>
                $this->lead->map(fn($lead) => [
                    'id' => $lead->id,
                    'name' => $lead->name,
                    'email' => $lead->email,
                    'phone' => $lead->phone,
                ]),
            ),
            'attachments' => array_merge(
                $this->company->invoice_attachments->toArray(),
                $this->invoiceAttachments->toArray()
            ),
            'company' => $this->whenLoaded('company', fn() => [
                'id' => $this->company->id,
                'name' => $this->company->name,
                'address' => $this->company->latest_address
            ]),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
