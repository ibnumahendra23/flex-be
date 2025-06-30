<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkAgreement extends Model
{
    use HasUuids;
    
    /** @use HasFactory<\Database\Factories\WorkAgreementFactory> */
    use HasFactory;

    protected $fillable = [
        'company_id',
        'warranty',
    ];

    public function payments()
    {
        return $this->hasMany(WorkAgreementPayment::class, 'agreement_id');
    }

    public function exclusions()
    {
        return $this->hasMany(WorkAgreementExclusion::class, 'agreement_id');
    }
}
