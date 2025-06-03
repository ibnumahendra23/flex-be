<?php

namespace App\Http\Resources\Dashboard;

use App\Enums\InvoiceStatusEnum;
use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class InvoiceResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        $statusEnum = InvoiceStatusEnum::from($this->status);

        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'title' => $this->title,
            'description' => $this->description ?? '-',
            'subtotal' => $this->subtotal,
            'tax_rate' => $this->tax_rate,
            'tax_amount' => $this->tax_amount,
            'discount_amount' => $this->discount_amount,
            'total_amount' => $this->total_amount,
            'status' => $statusEnum->value,
            'status_label' => $statusEnum->label(),
            'due_date' => $this->due_date?->format('Y-m-d'),
            'issue_date' => $this->issue_date->format('Y-m-d'),
            'payment_terms' => $this->payment_terms ?? '-',
            'notes' => $this->notes ?? '-',
            'sent_at' => $this->sent_at?->format('Y-m-d H:i:s'),
            'paid_at' => $this->paid_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'company' => new CompanyResource($this->whenLoaded('company')),
            'project' => new ProjectResource($this->whenLoaded('project')),
            'items' => InvoiceItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
