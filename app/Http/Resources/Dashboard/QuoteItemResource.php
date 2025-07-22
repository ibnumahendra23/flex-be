<?php

namespace App\Http\Resources\Dashboard;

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
            'title' => $this->title,
            'product_id' => $this->product_id,
            'product_title' => $this->whenLoaded('product', fn () => $this->product->title ?? ''),
            'description' => $this->description,
            // 'detailed_description' => $this->detailed_description,
            'quantity' => $this->quantity,
            'unit' => $this->unit,
            'unit_price' => $this->unit_price,
            // 'vat_rate' => $this->vat_rate,
            'vat_amount' => $this->vat_amount,
            'total' => $this->total,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
