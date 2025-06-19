<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

/**
 * @OA\Schema(
 *     schema="CompanyAgendaResource",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Development Team"),
 *     @OA\Property(property="description", type="string", example="Handles all development tasks."),
 *     @OA\Property(property="color", type="string", example="#FF5733"),
 *     @OA\Property(property="type", type="string", example="internal"),
 *     @OA\Property(property="company_users", type="array", @OA\Items(ref="#/components/schemas/CompanyUserResource")),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class CompanyAgendaResource extends BaseResource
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
            'company_id' => $this->company_id ?? '-',
            'title' => $this->title ?? '-',
            'start_time' => $this->start_time ?? '-',
            'end_time' => $this->end_time ?? '-',
            'sales_appointment' => $this->sales_appointment ?? '-',
            'executor_appointment' => $this->executor_appointment ?? '-',
        ];
    }
}
