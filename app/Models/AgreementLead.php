<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AgreementLead extends Model
{
    use HasUuids;

    protected $fillable = [
        'agreement_id',
        'lead_id'
    ];

    public function agreement()
    {
        return $this->belongsTo(Agreement::class);
    }
}
