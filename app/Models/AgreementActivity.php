<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AgreementActivity extends Model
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
        'total'
    ];
}
