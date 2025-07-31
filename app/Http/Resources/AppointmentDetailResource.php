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
            'time' => $this->time,
            'title' => $this->appointment->title,
            'description' => $this->appointment->description,
            'lead' => $this->appointment->lead,
            'team' => new CompanyTeamResource($this->whenLoaded('team')),
        ];
    }
}
