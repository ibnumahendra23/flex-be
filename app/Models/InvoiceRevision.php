<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class InvoiceRevision extends Model
{
    use HasUuids;

    protected $fillable = [
        'invoice_id',
        'lead_id'
    ];
}
