<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Enums\LeadStatusEnum;
use App\Http\Resources\BaseResource;
use App\Models\AgreementLead;
use App\Models\InvoiceLead;
use App\Models\QuoteLead;

/**
 * @OA\Schema(
 *     schema="LeadResource",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="John Doe"),
 *     @OA\Property(property="email", type="string", example="john.doe@example.com"),
 *     @OA\Property(property="phone", type="string", example="+1234567890"),
 *     @OA\Property(property="status", type="string", example="new"),
 *     @OA\Property(property="status_label", type="string", example="New"),
 *     @OA\Property(property="address", type="object"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class LeadResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // dd(QuoteLead::where('lead_id', $this->id)->with('quote')->get()->sum('total_amount'));
        $status = null;
        if ($this->relationLoaded('companies') && $this->companies->isNotEmpty()) {
            $status = $this->companies[0]->pivot->status ?? null;
        }
        $status = $status ?? $this->status ?? null;

        $quoteLeads = QuoteLead::where('lead_id', $this->id)->with('quote')->get();
        $totalQuote = $quoteLeads->pluck('quote.total_amount')->sum();
        $lastQuoteStatus = optional(
            $quoteLeads->sortByDesc(fn($item) => $item->quote?->created_at)->first()?->quote
        )->status;

        $agreementLeads = AgreementLead::where('lead_id', $this->id)->with('agreement')->get();
        $totalAgreement = $agreementLeads->pluck('agreement.total_amount')->sum();
        $lastAgreementStatus = optional(
            $agreementLeads->sortByDesc(fn($item) => $item->agreement?->created_at)->first()?->agreement
        )->status;

        $invoiceLeads = InvoiceLead::where('lead_id', $this->id)->with('invoice')->get();
        $totalInvoice = $invoiceLeads->pluck('invoice.total_amount')->sum();
        $lastInvoiceStatus = optional(
            $invoiceLeads->sortByDesc(fn($item) => $item->invoice?->created_at)->first()?->invoice
        )->status;

        return [
            'id' => $this->id,
            'name' => $this->name ?? '-',
            'email' => $this->email ?? '-',
            'phone' => $this->phone ?? '-',
            'source' => $this->source ?? '-',
            'status' => $status,
            'status_label' => $status ? LeadStatusEnum::from($status)->label() : null,
            'statuses' => [
                'quote' => $lastQuoteStatus ?? null,
                'agreement' => $lastAgreementStatus ?? null,
                'invoice' => $lastInvoiceStatus ?? null,
            ],
            'values' => [
                'quote' => $totalQuote ?? null,
                'agreement' => $totalAgreement ?? null,
                'invoice' => $totalInvoice ?? null,
            ],
            'address' => $this->whenLoaded('address'),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
