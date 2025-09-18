<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LeadWoz extends Model
{
    use HasUuids;

    protected $fillable = [
        'lead_id',
        'woz_value',
        'gross_salary',
        'property_type',
        'construction_year',
        'property_size',
        'address',
        'status'
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
