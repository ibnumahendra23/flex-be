<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class WorkAgreementExclusion extends Model
{
    use HasUuids;
    
    protected $fillable = [
        'company_id',
        'work_agreement_id',
        'agreement_id',
        'description',
    ];



    public function workAgreement()
    {
        return $this->belongsTo(WorkAgreement::class, 'work_agreement_id', 'id');
    }
}
