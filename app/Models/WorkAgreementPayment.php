<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class WorkAgreementPayment extends Model
{
    use HasUuids;
    
    protected $fillable = [
        'company_id',
        'work_agreement_id',
        'agreement_id',
        'payment_method',
        'total_cash',
    ];

    public function workAgreement()
    {
        return $this->belongsTo(WorkAgreement::class, 'agreement_id');
    }

    public function terms()
    {
        return $this->hasMany(WorkAgreementPaymentTerm::class, 'payment_id');
    }
}
