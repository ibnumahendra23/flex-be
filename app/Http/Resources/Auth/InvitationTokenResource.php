<?php

namespace App\Http\Resources\Auth;

use App\Http\Resources\BaseResource;

class InvitationTokenResource extends BaseResource
{
    public function toArray($request): array
    {
        return [
            'company_name' => $this->company->name,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }
}