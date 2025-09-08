<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CalculatorMaterial extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'calculator_id',
        'material',
        'unit',
        'price_per_unit',
        'quantity',
        'total_price',
    ];

    public function calculator()
    {
        return $this->belongsTo(Calculator::class);
    }
}
