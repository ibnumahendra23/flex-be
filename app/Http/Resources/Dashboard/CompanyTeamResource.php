<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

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
                    return $companyUser;
                });
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
