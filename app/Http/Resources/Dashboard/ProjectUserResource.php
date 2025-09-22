<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

/**
 * @OA\Schema(
 *     schema="ProjectUserResource",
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
class ProjectUserResource extends BaseResource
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
            'name' => $this->employee->user->name ?? '-',
            'email' => $this->employee->user->email ?? '-',
            'phone' => $this->employee->user->phone ?? '-',
            'role' => $this->employee->company_user_role->name ?? '-',
            'day_rate' => $this->employee->day_rate,
            'workdays' => $this->employee->work_days ?? '-',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
