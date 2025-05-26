<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Enums\LeadStatusEnum;
use App\Http\Resources\BaseResource;

class LeadResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $statusEnum = LeadStatusEnum::tryFrom($this->status) ?? LeadStatusEnum::NEW;

        return [
            'id' => $this->id,
            'name' => $this->name ?? '-',
            'email' => $this->email ?? '-',
            'phone' => $this->phone ?? '-',
            'status' => $statusEnum->value,
            'status_label' => $statusEnum->label(),
            'lead_addresses' => $this->whenLoaded('lead_addresses'),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
