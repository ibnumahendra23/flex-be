<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AgreementPaymentTerm extends Model
{
    use HasUuids;

    protected $fillable = [
        'payment_id',
        'description',
        'status',
        'percentage',
        'total_price'
    ];
}
