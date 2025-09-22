<?php

namespace App\Http\Resources\Dashboard;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class CalculatorOtherResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'calculator_id' => $this->calculator_id,
            'description' => $this->description,
            'costs' => $this->costs,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
