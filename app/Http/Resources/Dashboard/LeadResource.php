<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Enums\LeadStatusEnum;

class LeadResource extends JsonResource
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
            'address' => [
                'address' => $this->address->address ?? '-',
                'postal_code' => $this->address->postal_code ?? '-',
                'house_number' => $this->address->house_number ?? '-',
                'house_number_addition' => $this->address->house_number_addition ?? null,
                'city' => $this->address->city ?? '-',
                'province' => $this->address->province ?? '-',
            ],
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
