<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentTeamResource extends JsonResource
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
            'company_team_id' => $this->company_team_id,
            'title' => $this->title,
            'description' => $this->description,
            'date' => $this->date,
            'status' => $this->status,
            'appointment_type' => $this->appointment_type,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'time' => $this->whenLoaded('time'),
            'lead' => $this->whenLoaded('lead'),
        ];
    }
}
