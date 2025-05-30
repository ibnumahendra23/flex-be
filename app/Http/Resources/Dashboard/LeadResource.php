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
            $status = null;
                if ($this->relationLoaded('companies') && $this->companies->isNotEmpty()) {
                    $status = $this->companies[0]->pivot->status ?? null;
                }
            $status = $status ?? $this->status ?? null;

        return [
            'id' => $this->id,
            'name' => $this->name ?? '-',
            'email' => $this->email ?? '-',
            'phone' => $this->phone ?? '-',
            'status' => $status,
            'status_label' => $status ? LeadStatusEnum::from($status)->label() : null,
            'address' => $this->whenLoaded('address'),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
