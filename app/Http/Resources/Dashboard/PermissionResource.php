<?php

namespace App\Http\Resources\Dashboard;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class PermissionResource extends BaseResource
{
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->features->id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
