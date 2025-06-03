<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
            'name' => $this->name,
            'description' => $this->description,
            'vat_number' => $this->vat_number,
            'kvk_number' => $this->kvk_number,
            'phone' => $this->phone,
            'email' => $this->email,
            'website' => $this->website,
            'logo_url' => $this->logo_url,
            'logo_public_id' => $this->logo_public_id,
            'status' => $this->status,
            'stripe_id' => $this->stripe_id,
            'pm_type' => $this->pm_type,
            'pm_last_four' => $this->pm_last_four,
            'trial_ends_at' => $this->trial_ends_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // Relationships (only when loaded)
            'domains' => CompanyDomainResource::collection($this->whenLoaded('domains')),
            'teams' => CompanyTeamResource::collection($this->whenLoaded('teams')),
            'users' => UserResource::collection($this->whenLoaded('users')),
            'leads' => LeadResource::collection($this->whenLoaded('leads')),
        ];
    }
}
