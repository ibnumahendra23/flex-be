<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Dashboard\QuoteItemResource;

class AgreementDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'agreement_number' => $this->agreement_number,
            'status' => $this->status,
            'start_date' => $this->start_date,
            'description' => $this->description,
            'description_work' => $this->description_work,
            'warranty' => $this->warranty,
            'general_term_conditions' => $this->general_term_conditions,

            'subtotal' => $this->subtotal,
            'vat_amount' => $this->vat_amount,
            'discount_amount' => $this->discount_amount,
            'discount_type' => $this->discount_type,
            'total_amount' => $this->total_amount,

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            'exclusions' => $this->whenLoaded('agremeentExclusions'),
            'payment' => $this->whenLoaded('agremeentPayment', function () {
                return [
                    'payment_method' => $this->agremeentPayment->payment_method,
                    'total_cash' => $this->agremeentPayment->total_cash,
                    'terms' => $this->agremeentPayment->terms,
                ];
            }),
            'attachments' => array_merge(
                $this->company->agreement_attachments->toArray(),
                $this->agremeentAttachments->toArray()
            ),
            'quotes' => $this->whenLoaded('quote'),
            'leads' => $this->whenLoaded('lead'),
            'items' => QuoteItemResource::collection($this->whenLoaded('agreementItems')),
            'address' => $this->whenLoaded('agreementAddress'),
            'company' => $this->whenLoaded('company', fn() => [
                'id' => $this->company->id,
                'name' => $this->company->name,
                'address' => $this->company->latest_address
            ]),
        ];
    }
}
