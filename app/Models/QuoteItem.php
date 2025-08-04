<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteItem extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'quote_id',
        'title',
        'product_id',
        'description',
        'detailed_description',
        'quantity',
        'unit',
        'unit_price',
        'total',
        'vat_rate',
        'vat_amount',
        'quote_id',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
        'vat_rate' => 'decimal:2',
        'vat_amount' => 'decimal:2',
    ];

    // protected static function boot()
    // {
    //     parent::boot();

    //     static::saving(function ($item) {
    //         // Calculate total without VAT
    //         $subtotal = $item->quantity * $item->unit_price;
            
    //         // Calculate VAT amount
    //         $vatRate = $item->vat_rate ?? 0;
    //         $item->vat_amount = ($subtotal * $vatRate) / 100;
            
    //         // Calculate total including VAT
    //         $item->total = $subtotal + $item->vat_amount;
    //     });

    //     static::saved(function ($item) {
    //         $item->quote->calculateTotals();
    //     });

    //     static::deleted(function ($item) {
    //         $item->quote->calculateTotals();
    //     });
    // }

    // Relationships
    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }


    public function product(): BelongsTo
    {
        return $this->belongsTo(CompanyProduct::class);
    }
}
