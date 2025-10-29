<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class CalculatorOther extends Model
{
    use HasUuids;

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
