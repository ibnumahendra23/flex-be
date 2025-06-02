<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

/**
 * @OA\Schema(
 *     schema="CompanyPackageItemResource",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Development Team"),
 *     @OA\Property(property="description", type="string", example="Handles all development tasks."),
 *     @OA\Property(property="color", type="string", example="#FF5733"),
 *     @OA\Property(property="type", type="string", example="internal"),
 *     @OA\Property(property="company_users", type="array", @OA\Items(ref="#/components/schemas/CompanyUserResource")),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class CompanyPackageItemResource extends BaseResource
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
            'user_id' => $this->user_id,
            'package_item_id' => $this->package_item_id,
            'user' => $this->user,
            'package_item' => $this->packageItem,
        ];
    }
}
