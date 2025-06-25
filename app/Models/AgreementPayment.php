<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AgreementPayment extends Model
{
    use HasUuids;

    protected $fillable = [
        'agreement_id',
        'payment_method',
        'total_amount',
        'total_percentage'
    ];

    public function terms()
    {
        return $this->hasMany(AgreementPaymentTerm::class);
    }
}
