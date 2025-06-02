<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\BaseResource;

/**
 * @OA\Schema(
 *     schema="SubscriptionResource",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="type", type="string", example="default"),
 *     @OA\Property(property="stripe_id", type="string", example="sub_123"),
 *     @OA\Property(property="stripe_status", type="string", example="active"),
 *     @OA\Property(property="stripe_price", type="string", example="price_123"),
 *     @OA\Property(property="quantity", type="integer", example=1),
 *     @OA\Property(property="trial_ends_at", type="string", format="date-time", example="2024-06-01T00:00:00Z"),
 *     @OA\Property(property="ends_at", type="string", format="date-time", example="2024-12-01T00:00:00Z"),
 *     @OA\Property(property="user", ref="#/components/schemas/UserResource"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class SubscriptionResource extends BaseResource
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
            'type' => $this->type,
            'stripe_id' => $this->stripe_id,
            'stripe_status' => $this->stripe_status,
            'stripe_price' => $this->stripe_price,
            'quantity' => $this->quantity,
            'trial_ends_at' => $this->trial_ends_at,
            'ends_at' => $this->ends_at,
            'user' => new UserResource($this->whenLoaded('user')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

/**
 * @OA\Schema(
 *     schema="SubscriptionResource",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="type", type="string", example="default"),
 *     @OA\Property(property="stripe_id", type="string", example="sub_123"),
 *     @OA\Property(property="stripe_status", type="string", example="active"),
 *     @OA\Property(property="stripe_price", type="string", example="price_123"),
 *     @OA\Property(property="quantity", type="integer", example=1),
 *     @OA\Property(property="trial_ends_at", type="string", format="date-time", example="2024-06-01T00:00:00Z"),
 *     @OA\Property(property="ends_at", type="string", format="date-time", example="2024-12-01T00:00:00Z"),
 *     @OA\Property(property="user", ref="#/components/schemas/UserResource"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
