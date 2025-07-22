<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class InvoiceItem
 * 
 * @property string $id
 * @property string $invoice_id
 * @property string $description
 * @property float $quantity
 * @property float $unit_price
 * @property float $total_price
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Invoice $invoice
 */
class InvoiceItem extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'invoice_items';
    public $incrementing = false;

    protected $fillable = [
        'invoice_id',
        'quantity',
        'product_id',
        'unit',
        'title',
        'description',
        'unit_price',
        'total',
        'vat_amount',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    // protected static function boot()
    // {
    //     parent::boot();
        
    //     static::saving(function ($item) {
    //         $item->total_price = $item->quantity * $item->unit_price;
    //     });
    // }

    public function product(): BelongsTo
    {
        return $this->belongsTo(CompanyProduct::class);
    }
}
