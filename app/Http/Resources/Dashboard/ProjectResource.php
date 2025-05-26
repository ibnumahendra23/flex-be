<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Enums\ProjectStatusEnum;
use App\Http\Resources\BaseResource;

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
            'name' => $this->name ?? '-',
            'description' => $this->description ?? '-',
            // 'status' => ProjectStatusEnum::from($this->status)->value,
            'status' => $statusEnum->value,
            'status_label' => $statusEnum->label(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
