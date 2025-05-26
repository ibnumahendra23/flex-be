<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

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
            'features' => $this->features ?? '-',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
