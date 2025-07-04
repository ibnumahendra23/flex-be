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
        'terms_and_conditions'
    ];

    public function payment()
    {
        return $this->hasOne(WorkAgreementPayment::class);
    }

    public function exclusions()
    {
        return $this->hasMany(WorkAgreementExclusion::class);
    }
}
