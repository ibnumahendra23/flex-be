<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CalculatorMaterialSection extends Model
{
    use HasUuids;

    protected $fillable = [
        'calculator_section_id',
        'calculator_material_id',
        'quantity',
    ];

    public function material()
    {
        return $this->belongsTo(CalculatorMaterial::class, 'calculator_material_id', 'id');
    }
}
