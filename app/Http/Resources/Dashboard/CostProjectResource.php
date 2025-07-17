<?php

namespace App\Http\Resources\Dashboard;

use App\Enums\InvoiceStatusEnum;
use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class CostProjectResource extends BaseResource
{
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'project' => $this->project,
            // 'created_at' => $this->created_at,
            // 'updated_at' => $this->updated_at,
        ];
    }
}
