<?php

namespace App\Http\Resources\Dashboard;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class MemberResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company' => $this->company,
            'name' => $this->name,
            'package' => $this->package,
            'status' => $this->status,
            'member_since' => $this->member_since,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
