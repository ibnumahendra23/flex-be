<?php

namespace App\Http\Resources\Dashboard;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class PipelineDetailResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'pipeline_card_id' => $this->pipeline_card_id,
            'warranty' => $this->warranty,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'lead' => $this->whenLoaded('lead'),
            'notes' => $this->whenLoaded('notes'),
            'documents' => $this->whenLoaded('documents'),
            'appointments' => $this->whenLoaded('appointments'),
        ];
    }
}
