<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Dashboard\QuoteItemResource;

class WorkAgreementResource extends JsonResource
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
            'warranty' => $this->warranty,
            'terms_and_conditions' => $this->terms_and_conditions,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            'exclusions' => $this->whenLoaded('exclusions'),
            'payment' => $this->whenLoaded('payment', function () {
                return [
                    'payment_method' => $this->payment->payment_method,
                    'total_cash' => $this->payment->total_cash,
                    'terms' => $this->payment->terms,
                ];
            }),
        ];
    }
}
