<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class InvoiceAddress extends Model
{
    use HasFactory;
	use HasUuids;
    
    protected $fillable = [
        'invoice_id',
        'street',
        'postal_code',
        'house_number',
        'house_number_addition',
        'city',
        'province'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
