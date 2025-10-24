<?php

namespace App\Http\Resources;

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
            'lead_id' => $this->lead_id,
            'quote_number' => $this->quote_number,
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'planned_start_date' => $this->planned_start_date?->format('Y-m-d'),
            'status' => $this->status,
            'subtotal' => $this->subtotal,
            'vat_amount' => $this->vat_amount,
            'total_amount' => $this->total_amount,
            'valid_until' => $this->valid_until?->format('Y-m-d'),
            'expiration_date' => $this->expiration_date?->format('Y-m-d'),
            'notes' => $this->notes,
            'terms_conditions' => $this->terms_conditions,
            'sent_at' => $this->sent_at?->toISOString(),
            'viewed_at' => $this->viewed_at?->toISOString(),
            'accepted_at' => $this->accepted_at?->toISOString(),
            'rejected_at' => $this->rejected_at?->toISOString(),
            'revised_at' => $this->revised_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // Relationships
            'lead' => new LeadResource($this->whenLoaded('lead')),
            'items' => QuoteItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
