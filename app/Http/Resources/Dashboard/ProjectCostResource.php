<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

/**
 * @OA\Schema(
 *     schema="ProjectCostResource",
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
class ProjectCostResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->cost->id,
            'project_id' => $this->cost->project_id,
            'company' => $this->cost->company,
            'due_date' => $this->cost->due_date,
            'description' => $this->cost->description,
            'type' => $this->cost->type,
            'note' => $this->cost->notes,
            'amount' => $this->cost->amount,
            'percentage' => $this->cost->percentage,
            'vat_amount' => $this->cost->vat_amount,
            'total_amount' => $this->cost->total_amount,
            'status' => $this->cost->status,
            'tags' => $this->cost->tags,
            'created_at' => $this->cost->created_at,
            'updated_at' => $this->cost->updated_at,
        ];
    }
}
