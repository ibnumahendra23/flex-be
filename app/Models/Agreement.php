<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agreement extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'company_id',
        'agreement_number',
        'lead_id',
        'description',
        'description_work',
        'warranty',
        'start_date',
        'status',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount_amount',
        'discount_type',
        'total_inc_vat',
        'total_amount',
        'general_term_conditions'
    ];
}
