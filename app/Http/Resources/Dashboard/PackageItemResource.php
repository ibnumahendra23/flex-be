<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageItemResource extends JsonResource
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
            'stripe_price_id' => $this->stripe_price_id,
            'stripe_product_id' => $this->stripe_product_id,
            'unit_amount' => $this->unit_amount,
            'trial_period' => $this->trial_period,
            'currency' => $this->currency,
            'interval' => $this->interval,
            'discount_amount' => $this->discount_amount,
            'discount_valid_at' => $this->discount_valid_at,
            'package' => new PackageResource(
                $this->whenLoaded('package')
            ),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
