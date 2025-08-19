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
 *     schema="LeadNoteResource",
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
class LeadReviewResource extends BaseResource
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
            'stars' => $this->stars,
            'review' => $this->review,
            'reviewed_at' => $this->reviewed_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'lead' => $this->whenLoaded('lead'),
            'invoice' => new InvoiceResource($this->whenLoaded('invoice')),
        ];
    }
}
