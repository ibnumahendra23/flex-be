<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgreementDetailResource extends JsonResource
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
            'agreement_number' => $this->agreement_number,
            'status' => $this->status,
            'amount' => $this->total_amount,
            'start_date' => $this->start_date,
            'description' => $this->description,
            'work_description' => $this->description_work,
            'warranty' => $this->warranty,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'quote' => $this->whenLoaded('quote'),
            'exclusions' => $this->whenLoaded('agremeentExclusions'),
            'payment' => $this->whenLoaded('agremeentPayment'),
            'attachments' => $this->whenLoaded('agremeentAttachments'),
            'lead' => $this->whenLoaded('lead'),
        ];
    }
}
