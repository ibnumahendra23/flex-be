<?php

namespace App\Http\Resources\Dashboard;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class PipelineDocumentResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'type_id' => $this->type_id,
            'name' => $this->name,
            'url' => $this->url,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'quote' => $this->whenLoaded('quoteAttachments'),
            'agreement' => $this->whenLoaded('agreementAttachments'),
            'invoice' => $this->whenLoaded('invoiceAttachments'),
        ];
    }
}
