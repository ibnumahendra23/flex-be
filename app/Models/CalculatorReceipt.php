<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CalculatorReceipt extends Model
{
    use HasUuids;

    protected $fillable = [
        'calculator_id',
        'company_product_id',
    ];

    public function calculator()
    {
        return $this->belongsTo(Calculator::class);
    }

    public function product()
    {
        return $this->belongsTo(CompanyProduct::class);
    }

    public function sections()
    {
        return $this->hasMany(CalculatorSection::class);
    }
}
