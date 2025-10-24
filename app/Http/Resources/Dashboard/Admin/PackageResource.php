<?php

namespace App\Http\Resources\Dashboard\Admin;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class PackageResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'items' => $this->whenLoaded('package_items'),
            'features' => $this->whenLoaded('features', function () {
                return $this->features->map(function ($feature) {
                    return [
                        'id' => $feature->id,
                        'key' => $feature->key,
                        'name' => $feature->name,
                        'category' => $feature->category,
                        'created_at' => $this->created_at,
                        'updated_at' => $this->updated_at,
                    ];
                });
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
