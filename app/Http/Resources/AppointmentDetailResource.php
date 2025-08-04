<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentDetailResource extends JsonResource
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
            'date' => $this->date,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'appointment_type' => $this->appointment_type,
            'time' => $this->time,
            'lead' => $this->whenLoaded('lead'),
            'team' => $this->whenLoaded('team'),
            'address' => $this->whenLoaded('address'),
        ];
    }
}
