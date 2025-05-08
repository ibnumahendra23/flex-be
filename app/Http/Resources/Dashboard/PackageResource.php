<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageResource extends JsonResource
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
            'items' => PackageItemResource::collection($this->whenLoaded('items')),
            'features' => $this->features ?? '-',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
