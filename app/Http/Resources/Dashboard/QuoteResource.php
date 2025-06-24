<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuoteResource extends JsonResource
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
            'number' => $this->quote_number,
            'company_id' => $this->company_id,
            'quote_number' => $this->quote_number,
            'title' => $this->title,
            'description' => $this->description ? $this->description : '',
            'address' => $this->quoteAddresses,
            'planned_start_date' => $this->planned_start_date?->format('Y-m-d'),
            'subtotal' => $this->subtotal,
            'tax_rate' => $this->tax_rate,
            'tax_amount' => $this->tax_amount,
            'discount_amount' => $this->discount_amount,
            'total_amount' => $this->total_amount,
            'status' => [
                'value' => $this->status->value,
                'label' => $this->status->label(),
            ],
            'valid_until' => $this->valid_until?->format('Y-m-d'),
            'issue_date' => $this->issue_date?->format('Y-m-d'),
            'terms_conditions' => $this->terms_conditions,
            'notes' => $this->notes,
            'sent_at' => $this->sent_at?->toISOString(),
            'accepted_at' => $this->accepted_at?->toISOString(),
            'rejected_at' => $this->rejected_at?->toISOString(),
            'revised_at' => $this->revised_at?->toISOString(),
            'is_expired' => $this->isExpired(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            
            // Relationships
            'company' => $this->whenLoaded('company', function () {
                return [
                    'id' => $this->company->id,
                    'name' => $this->company->name,
                ];
            }),
            
            'leads' => $this->whenLoaded('leads', function () {
                return $this->leads->map(function ($lead) {
                    return [
                        'id' => $lead->id,
                        'name' => $lead->name,
                        'email' => $lead->email,
                        'phone' => $lead->phone,
                    ];
                });
            }),
            
            'items' => QuoteItemResource::collection($this->whenLoaded('quoteItems')),
        ];
    }
}
