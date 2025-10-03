<?php

namespace App\Http\Resources\Dashboard\Admin;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class TicketResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'ticket_number' => $this->ticket_number,
            'status' => $this->status,
            'priority' => $this->priority,
            'category' => $this->category,
            'company' => $this->whenLoaded('company'),
            'lead' => $this->whenLoaded('lead'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
