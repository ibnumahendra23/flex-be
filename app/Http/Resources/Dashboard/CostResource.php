<?php

namespace App\Http\Resources\Dashboard;

use App\Enums\InvoiceStatusEnum;
use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class CostResource extends BaseResource
{
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'company' => $this->company,
            'due_date' => $this->due_date,
            'description' => $this->description,
            'type' => $this->type,
            'amount' => $this->amount,
            'percentage' => $this->percentage,
            'vat_amount' => $this->vat_amount,
            'total_amount' => $this->total_amount,
            'status' => $this->status,
            'attachments' => $this->attachments,
            'tags' => $this->tags,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
