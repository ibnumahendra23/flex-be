<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Enums\ProjectStatusEnum;
use App\Http\Resources\BaseResource;

/**
 * @OA\Schema(
 *     schema="ProjectResource",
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
class ProjectResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $statusEnum = ProjectStatusEnum::from($this->status);

        return [
            'id' => $this->id,
            'project_number' => $this->project_number,
            'name' => $this->name ?? '-',
            'description' => $this->description ?? '-',
            'status' => $statusEnum->value,
            'status_label' => $statusEnum->label(),
            'start_date' => $this->start_date,
            'budget' => $this->budget,
            'profit' => $this->profit,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'address' => $this->address,
        ];
    }
}
