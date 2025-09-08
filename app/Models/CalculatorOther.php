<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CalculatorOther extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'calculator_id',
        'description',
        'costs',
    ];

    public function calculator()
    {
        return $this->belongsTo(Calculator::class);
    }
}
