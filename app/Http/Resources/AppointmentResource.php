<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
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
            'appointment_number' => $this->appointment_number,
            'title' => $this->title,
            'description' => $this->description,
            'date' => $this->date,
            'status' => $this->status,
            'appointment_type' => $this->appointment_type,

            // Relationships
            'lead' => $this->lead,
            'team' => $this->whenLoaded('team'),
            'address' => $this->whenLoaded('address'),
            'time' => $this->whenLoaded('time'),
        ];
    }
}
