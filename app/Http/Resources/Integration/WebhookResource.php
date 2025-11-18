<?php

namespace App\Http\Resources\Integration;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WebhookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'name' => $this->name,
            'event' => $this->event,
            'is_active' => (bool) $this->is_active,
            'allowed_domains' => $this->allowed_domains ?? [],
            'secret_token' => $this->secret_token,
            'last_triggered_at' => $this->last_triggered_at ? $this->last_triggered_at->toIso8601String() : null,
            'created_at' => optional($this->created_at)->toIso8601String(),
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];
    }
}
