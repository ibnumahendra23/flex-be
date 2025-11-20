<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $companyAttachments = $this->company->quotation_attachments->toArray();

        // Menambahkan 'default' => true ke setiap item dalam $companyAttachments
        $companyAttachments = array_map(function ($attachment) {
            $attachment['is_default'] = true;
            return $attachment;
        }, $companyAttachments);

        return [
            'id' => $this->id,
            'quote_number' => $this->quote_number,
            'company_id' => $this->company_id,
            'description' => $this->description ?? '',
            'address' => $this->quoteAddresses,
            'planned_start_date' => $this->planned_start_date->format('Y-m-d'),
            'status' => $this->status,
            'notes' => $this->notes,
            'customer_signature' => $this->customer_signature,
            'reject_reason' => $this->reject_reason,

            'subtotal' => $this->subtotal,
            'vat_amount' => $this->vat_amount,
            'discount_amount' => $this->discount_amount,
            'discount_type' => $this->discount_type,
            'total_amount' => $this->total_amount,

            'valid_until' => $this->valid_until?->format('Y-m-d'),
            'sent_at' => $this->sent_at?->toISOString(),
            'accepted_at' => $this->accepted_at?->toISOString(),
            'rejected_at' => $this->rejected_at?->toISOString(),
            'revised_at' => $this->revised_at?->toISOString(),
            'is_expired' => $this->isExpired(),
            'expiration_date' => $this->expiration_date,

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            'company' => $this->whenLoaded('company', fn() => [
                'id' => $this->company->id,
                'name' => $this->company->name,
            ]),
            'leads' => $this->whenLoaded(
                'leads',
                fn() =>
                $this->leads->map(fn($lead) => [
                    'id' => $lead->id,
                    'name' => $lead->name,
                    'email' => $lead->email,
                    'phone' => $lead->phone,
                ])
            ),
            'items' => QuoteItemResource::collection($this->whenLoaded('quoteItems')),
            'attachments' => array_merge(
                $companyAttachments,
                $this->quoteAttachments->toArray()
            ),
            'revisions' => $this->whenLoaded('quoteRevisions', fn () => $this->quoteRevisions->map(function ($revision) {
                return [
                    'id' => $revision->id,
                    'note' => $revision->note,
                    'created_at' => $revision->created_at?->toISOString(),
                ];
            })),
        ];
    }
}
