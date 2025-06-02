<?php

namespace App\Http\Resources\Dashboard;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

/**
 * @OA\Schema(
 *     schema="PackageItemResource",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="stripe_price_id", type="string", example="price_1"),
 *     @OA\Property(property="stripe_product_id", type="string", example="prod_1"),
 *     @OA\Property(property="unit_amount", type="number", format="float", example=9.99),
 *     @OA\Property(property="trial_period", type="integer", example=14),
 *     @OA\Property(property="currency", type="string", example="EUR"),
 *     @OA\Property(property="interval", type="string", example="month"),
 *     @OA\Property(property="discount_amount", type="number", format="float", example=2.00),
 *     @OA\Property(property="discount_valid_at", type="string", format="date-time", example="2025-06-03T12:00:00Z"),
 *     @OA\Property(property="package", ref="#/components/schemas/PackageResource"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class PackageItemResource extends BaseResource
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

/**
 * @OA\Schema(
 *     schema="PackageItemResource",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="stripe_price_id", type="string", example="price_1"),
 *     @OA\Property(property="stripe_product_id", type="string", example="prod_1"),
 *     @OA\Property(property="unit_amount", type="number", format="float", example=9.99),
 *     @OA\Property(property="trial_period", type="integer", example=14),
 *     @OA\Property(property="currency", type="string", example="EUR"),
 *     @OA\Property(property="interval", type="string", example="month"),
 *     @OA\Property(property="discount_amount", type="number", format="float", example=2.00),
 *     @OA\Property(property="discount_valid_at", type="string", format="date-time", example="2025-06-03T12:00:00Z"),
 *     @OA\Property(property="package", ref="#/components/schemas/PackageResource"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
