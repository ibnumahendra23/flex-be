<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

/**
 * @OA\Schema(
 *     schema="PackageResource",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Basic"),
 *     @OA\Property(property="description", type="string", example="Basic package description."),
 *     @OA\Property(property="package_items", type="array", @OA\Items(ref="#/components/schemas/PackageItemResource")),
 *     @OA\Property(property="features", type="array", @OA\Items(type="string"), example={"Feature 1", "Feature 2"}),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2023-01-01T00:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2023-01-01T00:00:00Z")
 * )
 */
class PackageResource extends BaseResource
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
            'name' => $this->name ?? '-',
            'description' => $this->description ?? '-',
            'package_items' => PackageItemResource::collection($this->whenLoaded('package_items')),
            'features' => $this->whenLoaded('features', function () {
                return $this->features->pluck('name')->toArray();
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}