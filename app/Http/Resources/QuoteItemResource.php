<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuoteItemResource extends JsonResource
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
            'quote_id' => $this->quote_id,
            'name' => $this->name,
            'description' => $this->description,
            'detailed_description' => $this->detailed_description,
            'quantity' => $this->quantity,
            'unit' => $this->unit,
            'unit_price' => $this->unit_price,
            'vat_rate' => $this->vat_rate,
            'vat_amount' => $this->vat_amount,
            'total_price' => $this->total_price,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // Relationships
            'quote' => new QuoteResource($this->whenLoaded('quote')),
        ];
    }
}
