<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CalculatorSection extends Model
{
    use HasUuids;

    protected $fillable = [
        'calculator_id',
        'name',
    ];
}
