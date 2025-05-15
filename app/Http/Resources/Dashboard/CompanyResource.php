<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Auth\UserResource;

class CompanyResource extends JsonResource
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
            'phone' => $this->phone ?? '-',
            'email' => $this->email ?? '-',
            'description' => $this->description ?? '-',
            'vat_number' => $this->vat_number ?? '-',
            'kvk_number' => $this->kvk_number ?? '-',
            'website' => $this->website ?? '-',
            'logo_url' => $this->logo_url ?? '-',
            'status' => $this->status,
            'address' => $this->whenLoaded('address'),
            'users' => UserResource::collection(
                $this->whenLoaded('users')
            ),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
