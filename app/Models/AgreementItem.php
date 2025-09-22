<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;


class AgreementItem extends Model
{
    use HasUuids;

    protected $fillable = [
        'agreement_id',
        'product_id',
        'title',
        'quantity',
        'unit',
        'description',
        'unit_price',
        'vat_amount',
        'total',
        'quote_id',
    ];


    public function product()
    {
        return $this->belongsTo(CompanyProduct::class);
    }
}
