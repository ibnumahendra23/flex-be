<?php

namespace App\Http\Resources\Dashboard;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class CalculatorReceiptResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product' => $this->product->title,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'sections' => $this->sections->map(function ($section) {
                return [
                    'id' => $section->id,
                    'name' => $section->name,
                    'created_at' => $this->created_at,
                    'updated_at' => $this->updated_at,
                    'materials' => $section->materials->map(function ($material) {
                        return [
                            'id' => $material->id,
                            'material' => $material->material->material,
                            'quantity' => $material->quantity,
                            'created_at' => $this->created_at,
                            'updated_at' => $this->updated_at,
                        ];
                    }),
                ];
            }),
        ];
    }
}
