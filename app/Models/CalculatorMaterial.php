<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CalculatorMaterial extends Model
{
    use HasUuids;

    protected $fillable = [
        'calculator_id',
        'material',
        'unit',
        'category',
        'type',
        'cogs',
    ];

    public function calculator()
    {
        return $this->belongsTo(Calculator::class);
    }
}
