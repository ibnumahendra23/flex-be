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
class LeadDetailResource extends BaseResource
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
            'name' => $this->name ?? '-',
            'email' => $this->email ?? '-',
            'phone' => $this->phone ?? '-',
            'source' => $this->source ?? '-',
            'status' => $this->status ?? '-',
            'company' => new CompanyResource($this->whenLoaded('company')),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
            'address' => $this->whenLoaded('address'),
            'woz' => $this->whenLoaded('woz_warde'),
        ];
    }
}
