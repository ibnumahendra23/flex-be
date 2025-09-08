<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CalculatorMaterialRate extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'calculator_id',
        'material',
        'price_per_day',
        'days',
        'total_price',
    ];

    public function calculator()
    {
        return $this->belongsTo(Calculator::class);
    }
}
