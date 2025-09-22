<?php

namespace App\Http\Resources\Dashboard\Admin;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class PackageFeatureResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'packages' => $this->whenLoaded('packages', function () {
                return $this->packages->map(function ($package) {
                    return [
                        'id' => $package->id,
                        'name' => $package->name,
                    ];
                });
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
