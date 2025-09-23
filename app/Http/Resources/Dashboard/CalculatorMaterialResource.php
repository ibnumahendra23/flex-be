<?php

namespace App\Http\Resources\Dashboard;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class CalculatorMaterialResource extends BaseResource
{
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'calculator_id' => $this->calculator_id,
            'material' => $this->material,
            'unit' => $this->unit,
            'category' => $this->category,
            'type' => $this->type,
            'cogs' => $this->cogs,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
