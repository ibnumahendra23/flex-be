<?php

namespace App\Http\Resources\Integration;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WebhookLogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'webhook_id' => $this->webhook_id,
            'company_id' => $this->company_id,
            'event' => $this->event,
            'origin_domain' => $this->origin_domain,
            'status' => $this->status,
            'http_code' => $this->http_code,
            'request_payload' => $this->request_payload,
            'response_body' => $this->response_body,
            'error_message' => $this->error_message,
            'created_at' => optional($this->created_at)->toIso8601String(),
            'webhook' => $this->whenLoaded('webhook', fn () => new WebhookResource($this->webhook)),
        ];
    }
}
