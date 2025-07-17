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
            // 'lead_id' => $this->lead_id,
            'title' => $this->title,
            'description' => $this->description,
            // 'date' => $this->date?->format('Y-m-d'),
            // 'start_time' => $this->start_time,
            // 'end_time' => $this->end_time,
            // 'status' => $this->status,
            // 'team_type' => $this->team_type,
            // 'team_id' => $this->team_id,
            // 'location' => $this->location,
            // 'coordinates' => $this->coordinates,
            // 'assigned_user_id' => $this->assigned_user_id,
            // 'notes' => $this->notes,
            // 'priority' => $this->priority,
            // 'priority_label' => $this->priority_label,
            // 'estimated_duration' => $this->estimated_duration,
            // 'duration_in_minutes' => $this->duration_in_minutes,
            // 'is_confirmed' => $this->is_confirmed,
            // 'confirmed_at' => $this->confirmed_at?->toISOString(),
            // 'confirmed_by' => $this->confirmed_by,
            // 'route_data' => $this->route_data,
            // 'is_overdue' => $this->is_overdue,
            // 'can_be_confirmed' => $this->canBeConfirmed(),
            // 'can_be_rescheduled' => $this->canBeRescheduled(),
            // 'start_datetime' => $this->start_datetime?->toISOString(),
            // 'end_datetime' => $this->end_datetime?->toISOString(),
            // 'created_at' => $this->created_at?->toISOString(),
            // 'updated_at' => $this->updated_at?->toISOString(),

            // Relationships
            'lead' => $this->lead,
            'appointment_dates' => $this->appointmentDates,
            'team' => new CompanyTeamResource($this->whenLoaded('team')),
            // 'assigned_user' => new UserResource($this->whenLoaded('assignedUser')),
            // 'confirmed_by_user' => new UserResource($this->whenLoaded('confirmedBy')),
            // 'company' => new CompanyResource($this->whenLoaded('company')),
        ];
    }
}
