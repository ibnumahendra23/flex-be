<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CalculatorMaterialSection extends Model
{
    use HasUuids;

    protected $fillable = [
        'section_id',
        'material_id',
        'quantity',
    ];

    public function material()
    {
        return $this->hasMany(CalculatorMaterial::class);
    }
}
