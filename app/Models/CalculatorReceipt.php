<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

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
        return $this->belongsTo(CompanyProduct::class, 'company_product_id', 'id');
    }

    public function sections()
    {
        return $this->hasMany(CalculatorSection::class);
    }

    /**
     * Apply a free-text search across name/email/phone.
     */
    // public function scopeSearch(Builder $query, ?string $search): Builder
    // {
    //     $search  = str_replace(',', '.', $search);

    //     $query->where(function (Builder $q) use ($search) {
    //         $q->where('title', 'like', "%{$search}%")
    //             ->orWhere('description', 'like', "%{$search}%")
    //             ->orWhere('date', 'like', "%{$search}%")
    //             ->orWhere('area', 'like', "%{$search}%")
    //             ->orWhere('type', 'like', "%{$search}%")
    //             ->orWhere('total_amount', 'like', "%{$search}%");
    //     });

    //     return $query;
    // }
}
