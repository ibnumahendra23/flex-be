<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

/**
 * @OA\Schema(
 *     schema="CompanyTeamResource",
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
class CompanyTeamResource extends BaseResource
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
            'description' => $this->description ?? '-',
            'color' => $this->color ?? '#000000',
            'type' => $this->type,
            'company_users' => $this->whenLoaded('company_team_users', function () {
                return $this->company_team_users->pluck('company_user')->map(function ($companyUser) {
                    return [
                        ...$companyUser->user->toArray(),
                        'company_team_user_id' => $this->company_team_users->pluck('id')->first(),
                    ];
                });
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
