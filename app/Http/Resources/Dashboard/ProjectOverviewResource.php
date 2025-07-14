<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Enums\ProjectStatusEnum;
use App\Http\Resources\BaseResource;

/**
 * @OA\Schema(
 *     schema="ProjectOverviewResource",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Project Alpha"),
 *     @OA\Property(property="description", type="string", example="Description of Project Alpha."),
 *     @OA\Property(property="status", type="string", example="active"),
 *     @OA\Property(property="status_label", type="string", example="Active"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class ProjectOverviewResource extends BaseResource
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
            "company_id" => $this->company_id,
            "name" => $this->name,
            "description" => $this->description,
            "status" => $this->status,
            "start_date" => $this->start_date,
            "budget" => $this->budget,
            "profit" => $this->profit,
            "total_document_quote" => $this->total_document_quote,
            "total_document_agreement" => $this->total_document_agreement,
            "total_document_invoice" => $this->total_document_invoice,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            "address" => $this->address ?? null,
            "project_leads" => $this->project_leads ?? null,
        ];
    }
}
